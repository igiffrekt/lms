<?php

namespace App\Services;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class CertificatePdfService
{
    /**
     * Generate PDF certificate content
     *
     * @param Certificate $certificate
     * @return string PDF content
     */
    public function generatePdf(Certificate $certificate): string
    {
        // Load certificate with relations
        $certificate->load(['user', 'course']);

        // Collect instructor names
        $instructorNames = $this->getInstructorNames($certificate->course);

        // Generate QR code for verification
        $verificationUrl = route('certificate', ['identifier' => $certificate->identifier]);
        $qrCode = $this->generateQrCode($verificationUrl);

        // Prepare template data
        $data = [
            'student_name' => $certificate->user->name,
            'course_title' => $certificate->course->title,
            'completion_date' => $this->formatDate($certificate->created_at),
            'certificate_id' => $certificate->identifier,
            'course_duration' => $certificate->course->total_duration(),
            'instructor_names' => $instructorNames,
            'qr_code' => $qrCode,
            'download_date' => date('Y. m. d.'),
            'course_level' => ucfirst($certificate->course->level ?? ''),
            'course_language' => ucfirst($certificate->course->language ?? ''),
            'number_of_lessons' => $certificate->course->lessons->count(),
        ];

        // Generate PDF using DOMPDF
        $pdf = Pdf::loadView('certificates.pdf', $data);

        // Set paper size and orientation (A4 landscape)
        $pdf->setPaper('a4', 'landscape');

        // Set options for better rendering
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
        ]);

        return $pdf->output();
    }

    /**
     * Generate PDF and return as download response
     *
     * @param Certificate $certificate
     * @return \Illuminate\Http\Response
     */
    public function downloadPdf(Certificate $certificate)
    {
        $certificate->load(['user', 'course']);

        $pdfContent = $this->generatePdf($certificate);

        // Generate filename: tanusitvany-{course_slug}-{date}.pdf
        $courseSlug = Str::slug($certificate->course->title);
        $date = date('Y-m-d');
        $filename = "tanusitvany-{$courseSlug}-{$date}.pdf";

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfContent),
        ]);
    }

    /**
     * Get instructor names from course
     *
     * @param \App\Models\Course $course
     * @return string
     */
    protected function getInstructorNames($course): string
    {
        $instructors = $course->instructors();

        if ($instructors->isEmpty()) {
            // Fall back to course creator
            return $course->creator->name ?? '';
        }

        return $instructors->pluck('name')->implode(', ');
    }

    /**
     * Generate QR code as SVG for PDF embedding
     *
     * @param string $url
     * @return string SVG content
     */
    protected function generateQrCode(string $url): string
    {
        // Generate QR code as SVG (SVG works better in PDF than PNG)
        return QrCode::size(100)
            ->format('svg')
            ->generate($url);
    }

    /**
     * Format date for Hungarian display
     *
     * @param mixed $date
     * @return string
     */
    protected function formatDate($date): string
    {
        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        // Hungarian date format: 2026. januar 28.
        $months = [
            1 => 'januar',
            2 => 'februar',
            3 => 'marcius',
            4 => 'aprilis',
            5 => 'majus',
            6 => 'junius',
            7 => 'julius',
            8 => 'augusztus',
            9 => 'szeptember',
            10 => 'oktober',
            11 => 'november',
            12 => 'december',
        ];

        $year = $date->format('Y');
        $month = $months[(int)$date->format('n')];
        $day = $date->format('j');

        return "{$year}. {$month} {$day}.";
    }
}
