<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Cv\CvSessionStore;
use App\Services\Pdf\CvPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PdfDownloadController extends Controller
{
    public function __construct(
        private readonly CvPdfService $pdfs,
        private readonly CvSessionStore $store,
    ) {
    }

    public function download(Request $request, string $session_uuid): BinaryFileResponse
    {
        $payment = Payment::query()->where('session_uuid', $session_uuid)->firstOrFail();
        // Always regenerate to avoid returning a stale PDF when data changes.
        $existing = is_string($payment->pdf_path) && $payment->pdf_path !== '' ? $payment->pdf_path : null;
        if (is_string($existing) && $existing !== '' && Storage::disk('local')->exists($existing)) {
            Storage::disk('local')->delete($existing);
        }

        $path = $this->pdfs->generateAndStore($session_uuid);
        $payment->pdf_path = $path;
        $payment->save();

        $absolute = Storage::disk('local')->path($path);

        $state = $this->store->get($session_uuid);
        $step1 = is_array($state['step_1'] ?? null) ? $state['step_1'] : [];
        $rawName = (string) ($step1['name'] ?? '');
        $rawName = trim($rawName) !== '' ? trim($rawName) : 'CV';
        $safeName = preg_replace('/[^A-Za-z0-9]+/', '_', $rawName);
        $safeName = trim((string) $safeName, '_');
        $safeName = $safeName !== '' ? $safeName : 'CV';
        $filename = "CV_{$safeName}.pdf";

        return response()->download($absolute, $filename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}

