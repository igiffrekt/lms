<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ExamQuestionImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * ExamQuestionImportController
 *
 * Handles Excel import workflow for bulk question upload.
 * Supports VIZ-05 requirement for mass population of question bank.
 */
class ExamQuestionImportController extends Controller
{
    public function __construct(
        protected ExamQuestionImportService $importService
    ) {}

    /**
     * Display the import form.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        return view('admin.exam_question.import');
    }

    /**
     * Upload file and show preview with validation results.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        $path = $file->store('temp/imports');
        $fullPath = storage_path('app/' . $path);

        $result = $this->importService->parseFile($fullPath);

        // Store path and valid rows in session for final import
        session(['import_file_path' => $fullPath]);
        session(['import_valid_rows' => $result['valid']]);

        return view('admin.exam_question.import_preview', [
            'valid' => $result['valid'],
            'errors' => $result['errors'],
            'total' => $result['total'],
        ]);
    }

    /**
     * Execute the import from session data.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function import(Request $request)
    {
        $validRows = session('import_valid_rows', []);
        $filePath = session('import_file_path');

        if (empty($validRows)) {
            Session::flash('error', get_phrase('Nincs importalhato kerdes.'));
            return redirect()->route('admin.exam_question.import');
        }

        try {
            $count = $this->importService->import($validRows, auth()->id());

            // Cleanup temp file
            if ($filePath && file_exists($filePath)) {
                unlink($filePath);
            }
            session()->forget(['import_file_path', 'import_valid_rows']);

            Session::flash('success', get_phrase($count . ' kerdes sikeresen importalva.'));
            return redirect()->route('admin.exam_questions.index');

        } catch (\Exception $e) {
            Session::flash('error', get_phrase('Import hiba: ') . $e->getMessage());
            return redirect()->route('admin.exam_question.import');
        }
    }

    /**
     * Download the Excel template file.
     * Falls back to CSV if XLSX not available.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function downloadTemplate()
    {
        // Prefer XLSX if available
        $xlsxPath = public_path('templates/question_import_template.xlsx');
        if (file_exists($xlsxPath)) {
            return response()->download($xlsxPath, 'kerdes_import_sablon.xlsx');
        }

        // Fall back to CSV
        $csvPath = public_path('templates/question_import_template.csv');
        if (file_exists($csvPath)) {
            return response()->download($csvPath, 'kerdes_import_sablon.csv', [
                'Content-Type' => 'text/csv',
            ]);
        }

        Session::flash('error', get_phrase('Sablon fajl nem talalhato. Futtasd: php artisan exam:generate-import-template'));
        return redirect()->back();
    }
}
