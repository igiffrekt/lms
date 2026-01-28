<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Collection;

/**
 * ExamExportService
 *
 * Handles Excel export for exam results (VIZ-18).
 * Exports detailed results with summary statistics.
 */
class ExamExportService
{
    /**
     * Export exam results to Excel.
     *
     * @param Exam $exam
     * @param array $filters [
     *   'status' => 'completed'|'all',
     *   'passed' => true|false|null,
     *   'date_from' => Carbon|null,
     *   'date_to' => Carbon|null,
     * ]
     * @return string File path
     */
    public function exportResults(Exam $exam, array $filters = []): string
    {
        $attempts = $this->getFilteredAttempts($exam, $filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Vizsga eredmenyek');

        // Headers
        $headers = [
            'A1' => 'Sorszam',
            'B1' => 'Felhasznalo nev',
            'C1' => 'Email',
            'D1' => 'Csoport',
            'E1' => 'Kezdes',
            'F1' => 'Befejezes',
            'G1' => 'Eltelt ido',
            'H1' => 'Helyes',
            'I1' => 'Hibas',
            'J1' => 'Szazalek',
            'K1' => 'Megfelelt',
            'L1' => 'Statusz',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Style headers
        $headerRange = 'A1:L1';
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E0E0E0'],
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Data rows
        $row = 2;
        foreach ($attempts as $index => $attempt) {
            $user = $attempt->user;

            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $user->name ?? 'N/A');
            $sheet->setCellValue("C{$row}", $user->email ?? 'N/A');
            $sheet->setCellValue("D{$row}", $user->userGroup->name ?? '-');
            $sheet->setCellValue("E{$row}", $attempt->started_at?->format('Y-m-d H:i'));
            $sheet->setCellValue("F{$row}", $attempt->completed_at?->format('Y-m-d H:i'));
            $sheet->setCellValue("G{$row}", $this->formatTime($attempt->time_spent_seconds));
            $sheet->setCellValue("H{$row}", $attempt->correct_count);
            $sheet->setCellValue("I{$row}", $attempt->wrong_count);
            $sheet->setCellValue("J{$row}", $attempt->score_percentage . '%');
            $sheet->setCellValue("K{$row}", $attempt->passed ? 'Igen' : 'Nem');
            $sheet->setCellValue("L{$row}", $this->getStatusLabel($attempt->status));

            // Color passed/failed
            if ($attempt->passed) {
                $sheet->getStyle("K{$row}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'C6EFCE'],
                    ],
                ]);
            } else {
                $sheet->getStyle("K{$row}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFC7CE'],
                    ],
                ]);
            }

            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Summary sheet
        $summarySheet = $spreadsheet->createSheet();
        $summarySheet->setTitle('Osszegzes');

        $totalAttempts = $attempts->count();
        $passedCount = $attempts->where('passed', true)->count();
        $avgScore = $attempts->avg('score_percentage');

        $summarySheet->setCellValue('A1', 'Vizsga neve');
        $summarySheet->setCellValue('B1', $exam->title);
        $summarySheet->setCellValue('A2', 'Osszes vizsgazo');
        $summarySheet->setCellValue('B2', $totalAttempts);
        $summarySheet->setCellValue('A3', 'Sikeres');
        $summarySheet->setCellValue('B3', $passedCount);
        $summarySheet->setCellValue('A4', 'Sikertelen');
        $summarySheet->setCellValue('B4', $totalAttempts - $passedCount);
        $summarySheet->setCellValue('A5', 'Sikeressegi arany');
        $summarySheet->setCellValue('B5', $totalAttempts > 0 ? round(($passedCount / $totalAttempts) * 100, 1) . '%' : 'N/A');
        $summarySheet->setCellValue('A6', 'Atlagos pontszam');
        $summarySheet->setCellValue('B6', round($avgScore ?? 0, 1) . '%');

        // Style summary headers
        $summarySheet->getStyle('A1:A6')->applyFromArray([
            'font' => ['bold' => true],
        ]);
        $summarySheet->getColumnDimension('A')->setAutoSize(true);
        $summarySheet->getColumnDimension('B')->setAutoSize(true);

        // Save file
        $filename = 'vizsga_eredmenyek_' . $exam->slug . '_' . now()->format('Y-m-d_His') . '.xlsx';
        $path = storage_path('app/exports/' . $filename);

        // Ensure directory exists
        if (!file_exists(storage_path('app/exports'))) {
            mkdir(storage_path('app/exports'), 0755, true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($path);

        return $path;
    }

    /**
     * Get filtered attempts for export.
     *
     * @param Exam $exam
     * @param array $filters
     * @return Collection
     */
    protected function getFilteredAttempts(Exam $exam, array $filters): Collection
    {
        $query = ExamAttempt::where('exam_id', $exam->id)
            ->with(['user.userGroup']);

        if (($filters['status'] ?? null) === 'completed') {
            $query->whereIn('status', ['completed', 'timed_out']);
        }

        if (isset($filters['passed'])) {
            $query->where('passed', $filters['passed']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('started_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('started_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('started_at', 'desc')->get();
    }

    /**
     * Format seconds to human-readable time.
     *
     * @param int|null $seconds
     * @return string
     */
    protected function formatTime(?int $seconds): string
    {
        if (!$seconds) return '-';

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $secs);
        }
        return sprintf('%d:%02d', $minutes, $secs);
    }

    /**
     * Get Hungarian label for attempt status.
     *
     * @param string $status
     * @return string
     */
    protected function getStatusLabel(string $status): string
    {
        return match ($status) {
            'completed' => 'Befejezve',
            'timed_out' => 'Ido lejart',
            'in_progress' => 'Folyamatban',
            'abandoned' => 'Megszakitva',
            default => $status,
        };
    }
}
