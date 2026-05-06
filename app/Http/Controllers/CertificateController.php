<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    protected CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    public function download(Certificate $certificate)
    {
        // Ensure user owns this certificate
        if ($certificate->user_id !== auth()->id()) {
            abort(403);
        }

        $pdf = $this->certificateService->generatePDF($certificate);
        
        return $pdf->download("certificate-{$certificate->certificate_number}.pdf");
    }

    public function show($certificateNumber)
    {
        $certificate = Certificate::where('certificate_number', $certificateNumber)
            ->with(['user', 'course'])
            ->firstOrFail();

        return view('certificates.verify', compact('certificate'));
    }
}
