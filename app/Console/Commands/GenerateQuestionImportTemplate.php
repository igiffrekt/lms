<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * Generate Excel template for question import.
 *
 * Run: php artisan exam:generate-import-template
 * Requires: composer require phpoffice/phpspreadsheet
 */
class GenerateQuestionImportTemplate extends Command
{
    protected $signature = 'exam:generate-import-template';
    protected $description = 'Generate Excel template for question import (requires phpoffice/phpspreadsheet)';

    public function handle()
    {
        if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $this->error('PhpSpreadsheet not installed. Run: composer require phpoffice/phpspreadsheet');
            return 1;
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Kerdesek');

        // Headers
        $headers = [
            'A1' => 'Kategoria',
            'B1' => 'Kerdes',
            'C1' => 'Tipus',
            'D1' => 'Valaszok',
            'E1' => 'Helyes valasz',
            'F1' => 'Nehezseg',
            'G1' => 'Pontszam',
            'H1' => 'Video URL',
            'I1' => 'Magyarazo video',
            'J1' => 'Magyarazat',
            'K1' => 'Publikus',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Header styling
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5'],
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);

        // Example row 1: MCQ
        $sheet->setCellValue('A2', 'Szabalypontok');
        $sheet->setCellValue('B2', 'Mi a szabalyos dobas tavolsaga?');
        $sheet->setCellValue('C2', 'mcq');
        $sheet->setCellValue('D2', '6 meter, 7 meter, 9 meter');
        $sheet->setCellValue('E2', '7 meter');
        $sheet->setCellValue('F2', '2');
        $sheet->setCellValue('G2', '1');
        $sheet->setCellValue('H2', '');
        $sheet->setCellValue('I2', '');
        $sheet->setCellValue('J2', 'A szabalyos dobas 7 meterrol tortenik');
        $sheet->setCellValue('K2', 'nem');

        // Example row 2: True/False
        $sheet->setCellValue('A3', 'Alapismeretek');
        $sheet->setCellValue('B3', 'A labdarugas csapatsport.');
        $sheet->setCellValue('C3', 'true_false');
        $sheet->setCellValue('D3', '');
        $sheet->setCellValue('E3', 'igaz');
        $sheet->setCellValue('F3', '1');
        $sheet->setCellValue('G3', '1');
        $sheet->setCellValue('H3', '');
        $sheet->setCellValue('I3', '');
        $sheet->setCellValue('J3', 'A labdarugas 11 fos csapatokkal jatszott sport');
        $sheet->setCellValue('K3', 'nem');

        // Example row 3: Fill blanks
        $sheet->setCellValue('A4', 'Teszt kategoria');
        $sheet->setCellValue('B4', 'Toltsd ki a hianyzo szot: A focilabda ___ alaku.');
        $sheet->setCellValue('C4', 'fill_blanks');
        $sheet->setCellValue('D4', '');
        $sheet->setCellValue('E4', 'gomb, kerek');
        $sheet->setCellValue('F4', '3');
        $sheet->setCellValue('G4', '2');
        $sheet->setCellValue('H4', '');
        $sheet->setCellValue('I4', '');
        $sheet->setCellValue('J4', '');
        $sheet->setCellValue('K4', 'igen');

        // Data row styling
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A2:K4')->applyFromArray($dataStyle);

        // Column widths
        $widths = ['A' => 18, 'B' => 45, 'C' => 12, 'D' => 30, 'E' => 20, 'F' => 10, 'G' => 10, 'H' => 25, 'I' => 25, 'J' => 35, 'K' => 10];
        foreach ($widths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        // Instructions sheet
        $instructionSheet = $spreadsheet->createSheet();
        $instructionSheet->setTitle('Utmutato');

        $instructions = [
            ['Oszlop', 'Mezo', 'Kotelezo', 'Leiras'],
            ['A', 'Kategoria', 'Igen', 'Kategoria neve vagy slug-ja (leteznie kell a rendszerben)'],
            ['B', 'Kerdes', 'Igen', 'A kerdes szovege'],
            ['C', 'Tipus', 'Igen', 'mcq, true_false, fill_blanks (vagy: feleletvalasztos, igaz_hamis, kitoltos)'],
            ['D', 'Valaszok', 'MCQ-nal', 'Vesszvel elvalasztva (pl: valasz1, valasz2, valasz3)'],
            ['E', 'Helyes valasz', 'Igen', 'MCQ: helyes valasz(ok), T/F: true/false vagy igaz/hamis, Kitoltos: elfogadott valaszok'],
            ['F', 'Nehezseg', 'Nem', '1-5 (alapertelmezett: 3)'],
            ['G', 'Pontszam', 'Nem', 'Egesz szam (alapertelmezett: 1)'],
            ['H', 'Video URL', 'Nem', 'Kerdes video linkje'],
            ['I', 'Magyarazo video', 'Nem', 'Megoldas video linkje'],
            ['J', 'Magyarazat', 'Nem', 'Szoveges magyarazat'],
            ['K', 'Publikus', 'Nem', 'igen/nem (alapertelmezett: nem)'],
        ];

        foreach ($instructions as $row => $data) {
            foreach ($data as $col => $value) {
                $instructionSheet->setCellValueByColumnAndRow($col + 1, $row + 1, $value);
            }
        }

        $instructionSheet->getStyle('A1:D1')->applyFromArray($headerStyle);
        $instructionSheet->getColumnDimension('A')->setWidth(10);
        $instructionSheet->getColumnDimension('B')->setWidth(18);
        $instructionSheet->getColumnDimension('C')->setWidth(12);
        $instructionSheet->getColumnDimension('D')->setWidth(70);

        // Set first sheet as active
        $spreadsheet->setActiveSheetIndex(0);

        // Save
        $path = public_path('templates/question_import_template.xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save($path);

        $this->info('Template generated: ' . $path);
        return 0;
    }
}
