<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificatePdfService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    protected CertificatePdfService $pdfService;

    public function __construct(CertificatePdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Download certificate as PDF
     *
     * @param string $identifier Certificate identifier
     * @return \Illuminate\Http\Response
     */
    public function downloadPdf(string $identifier)
    {
        // Find certificate by identifier
        $certificate = Certificate::where('identifier', $identifier)->first();

        if (!$certificate) {
            abort(404, get_phrase('Certificate not found'));
        }

        // Authorization: user must own the certificate or be admin
        $user = auth()->user();

        if (!$user) {
            abort(401, get_phrase('Authentication required'));
        }

        $isOwner = $certificate->user_id === $user->id;
        $isAdmin = $user->role === 'admin';

        if (!$isOwner && !$isAdmin) {
            abort(403, get_phrase('You are not authorized to download this certificate'));
        }

        // Generate and return PDF
        return $this->pdfService->downloadPdf($certificate);
    }
}
