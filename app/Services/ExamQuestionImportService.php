<?php

namespace App\Services;

use App\Models\ExamCategory;
use App\Models\ExamQuestion;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * ExamQuestionImportService
 *
 * Handles Excel import for bulk question upload with validation and preview.
 * Supports VIZ-05 requirement for mass population of question bank.
 *
 * Expected columns in order:
 * A: Kategoria (category name or slug)
 * B: Kerdes (question text)
 * C: Tipus (mcq/true_false/fill_blanks)
 * D: Valaszok (for MCQ: comma-separated options)
 * E: Helyes valasz (for MCQ: comma-separated correct, for T/F: true/false, for fill: comma-separated)
 * F: Nehezseg (1-5)
 * G: Pontszam (integer, default 1)
 * H: Video URL (optional)
 * I: Magyarazo video URL (optional)
 * J: Magyarazat szoveg (optional)
 * K: Publikus (igen/nem)
 */
class ExamQuestionImportService
{
    protected array $errors = [];
    protected array $validRows = [];
    protected array $categoryCache = [];

    /**
     * Parse Excel file and validate all rows.
     *
     * @param string $filePath Path to uploaded Excel file
     * @return array Contains 'valid', 'errors', and 'total' keys
     */
    public function parseFile(string $filePath): array
    {
        $this->errors = [];
        $this->validRows = [];
        $this->categoryCache = [];

        try {
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Skip header row
            array_shift($rows);

            foreach ($rows as $rowIndex => $row) {
                $rowNum = $rowIndex + 2; // Account for header and 0-index
                $this->validateRow($row, $rowNum);
            }
        } catch (\Exception $e) {
            $this->errors[] = "Fajl olvasasi hiba: " . $e->getMessage();
            Log::error('Excel parse error: ' . $e->getMessage());
        }

        return [
            'valid' => $this->validRows,
            'errors' => $this->errors,
            'total' => count($this->validRows) + count($this->errors),
        ];
    }

    /**
     * Validate a single row from the Excel file.
     *
     * @param array $row Row data
     * @param int $rowNum Row number for error messages
     */
    protected function validateRow(array $row, int $rowNum): void
    {
        // Skip empty rows
        if (empty(trim($row[0] ?? '')) && empty(trim($row[1] ?? ''))) {
            return;
        }

        $errors = [];

        // A: Category (required)
        $categoryName = trim($row[0] ?? '');
        if (empty($categoryName)) {
            $errors[] = "Kategoria megadasa kotelezo";
        }
        $category = $this->findCategory($categoryName);
        if (!$category && !empty($categoryName)) {
            $errors[] = "Ismeretlen kategoria: {$categoryName}";
        }

        // B: Question text (required)
        $title = trim($row[1] ?? '');
        if (empty($title)) {
            $errors[] = "Kerdes szovege kotelezo";
        }

        // C: Type (required, must be valid)
        $type = strtolower(trim($row[2] ?? ''));
        $typeMap = [
            'mcq' => 'mcq',
            'feleletvalasztos' => 'mcq',
            'true_false' => 'true_false',
            'igaz_hamis' => 'true_false',
            'igaz-hamis' => 'true_false',
            'fill_blanks' => 'fill_blanks',
            'kitoltos' => 'fill_blanks',
        ];
        $mappedType = $typeMap[$type] ?? null;
        if (!$mappedType) {
            $errors[] = "Ervenytelen tipus: {$type}. Hasznalj: mcq, true_false, fill_blanks";
        }

        // D: Options (required for MCQ)
        $optionsRaw = trim($row[3] ?? '');
        $options = [];
        if ($mappedType === 'mcq') {
            $options = array_filter(array_map('trim', explode(',', $optionsRaw)));
            if (count($options) < 2) {
                $errors[] = "MCQ kerdesnel legalabb 2 valasz kell";
            }
        }

        // E: Correct answer (required)
        $answerRaw = trim($row[4] ?? '');
        $correctAnswer = [];
        if (empty($answerRaw)) {
            $errors[] = "Helyes valasz megadasa kotelezo";
        } else {
            if ($mappedType === 'mcq') {
                $correctAnswer = array_filter(array_map('trim', explode(',', $answerRaw)));
                // Verify all correct answers exist in options
                foreach ($correctAnswer as $ca) {
                    if (!in_array($ca, $options)) {
                        $errors[] = "Helyes valasz '{$ca}' nem szerepel a valaszok kozott";
                    }
                }
            } elseif ($mappedType === 'true_false') {
                $tfVal = strtolower($answerRaw);
                if (!in_array($tfVal, ['true', 'false', 'igaz', 'hamis'])) {
                    $errors[] = "Igaz-hamis kerdesnel: true/false vagy igaz/hamis";
                }
                $correctAnswer = in_array($tfVal, ['true', 'igaz']) ? 'true' : 'false';
            } else {
                // fill_blanks: comma-separated accepted answers
                $correctAnswer = array_filter(array_map('trim', explode(',', $answerRaw)));
            }
        }

        // F: Difficulty (1-5)
        $difficultyRaw = trim($row[5] ?? '');
        $difficulty = !empty($difficultyRaw) ? (int)$difficultyRaw : 3;
        if ($difficulty < 1 || $difficulty > 5) {
            $errors[] = "Nehezseg 1-5 kozott kell legyen";
            $difficulty = 3;
        }

        // G: Points (default 1)
        $pointsRaw = trim($row[6] ?? '');
        $points = !empty($pointsRaw) ? (int)$pointsRaw : 1;
        if ($points < 1) {
            $points = 1;
        }

        // H, I, J: Optional fields
        $videoUrl = trim($row[7] ?? '');
        $explanationVideoUrl = trim($row[8] ?? '');
        $explanationText = trim($row[9] ?? '');

        // K: Public (igen/nem)
        $publicRaw = strtolower(trim($row[10] ?? 'nem'));
        $isPublic = in_array($publicRaw, ['igen', 'yes', 'true', '1']);

        if (!empty($errors)) {
            $this->errors[] = "Sor {$rowNum}: " . implode('; ', $errors);
            return;
        }

        $this->validRows[] = [
            'row_num' => $rowNum,
            'category_id' => $category?->id,
            'category_name' => $categoryName,
            'title' => $title,
            'type' => $mappedType,
            'options' => $mappedType === 'mcq' ? array_values($options) : null,
            'correct_answer' => $correctAnswer,
            'difficulty' => $difficulty,
            'points' => $points,
            'video_url' => $videoUrl ?: null,
            'explanation_video_url' => $explanationVideoUrl ?: null,
            'explanation_text' => $explanationText ?: null,
            'is_public' => $isPublic,
        ];
    }

    /**
     * Find category by name or slug with caching.
     *
     * @param string $nameOrSlug Category name or slug
     * @return ExamCategory|null
     */
    protected function findCategory(string $nameOrSlug): ?ExamCategory
    {
        if (empty($nameOrSlug)) {
            return null;
        }

        if (isset($this->categoryCache[$nameOrSlug])) {
            return $this->categoryCache[$nameOrSlug];
        }

        $category = ExamCategory::where('name', $nameOrSlug)
            ->orWhere('slug', $nameOrSlug)
            ->first();

        $this->categoryCache[$nameOrSlug] = $category;
        return $category;
    }

    /**
     * Import validated rows into the database.
     *
     * @param array $validRows Array of validated row data
     * @param int $createdBy User ID of the admin performing import
     * @return int Number of successfully imported questions
     * @throws \Exception On database error
     */
    public function import(array $validRows, int $createdBy): int
    {
        $imported = 0;

        DB::beginTransaction();
        try {
            foreach ($validRows as $row) {
                ExamQuestion::create([
                    'exam_category_id' => $row['category_id'],
                    'title' => $row['title'],
                    'type' => $row['type'],
                    'options' => $row['options'],
                    'correct_answer' => $row['correct_answer'],
                    'difficulty' => $row['difficulty'],
                    'points' => $row['points'],
                    'video_url' => $row['video_url'],
                    'explanation_video_url' => $row['explanation_video_url'],
                    'explanation_text' => $row['explanation_text'],
                    'is_public' => $row['is_public'],
                    'is_active' => true,
                    'created_by' => $createdBy,
                ]);
                $imported++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Question import failed: ' . $e->getMessage());
            throw $e;
        }

        return $imported;
    }

    /**
     * Get human-readable type name for display.
     *
     * @param string $type Question type
     * @return string Hungarian type name
     */
    public static function getTypeName(string $type): string
    {
        return match($type) {
            'mcq' => 'Feleletvalasztos',
            'true_false' => 'Igaz/Hamis',
            'fill_blanks' => 'Kitoltos',
            default => $type,
        };
    }
}
