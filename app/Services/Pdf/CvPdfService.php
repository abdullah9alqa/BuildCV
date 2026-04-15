<?php

namespace App\Services\Pdf;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Services\Cv\CvSessionStore;

final class CvPdfService
{
    public function __construct(
        private readonly CvSessionStore $store,
    ) {
    }

    public function generateAndStore(string $sessionUuid): string
    {
        $state = $this->store->get($sessionUuid);

        // Defensive: some cache backends may return JSON-encoded strings.
        if (is_string($state)) {
            $decoded = json_decode($state, true);
            $state = is_array($decoded) ? $decoded : [];
        }

        /** @var array<string, mixed> $data */
        $data = is_array($state) ? $state : [];

        $pdf = Pdf::loadView('cv.template', [
            // Keep both styles available: the full state ($data) and step shortcuts.
            'data' => $data,
            'step1' => $data['step_1'] ?? [],
            'step2' => $data['step_2'] ?? [],
            'step3' => $data['step_3'] ?? [],
        ])->setPaper('a4');

        $path = "cv/{$sessionUuid}.pdf";
        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
        Storage::disk('local')->put($path, $pdf->output());

        return $path;
    }

    public function getStoredPath(string $sessionUuid): ?string
    {
        $path = "cv/{$sessionUuid}.pdf";

        return Storage::disk('local')->exists($path) ? $path : null;
    }
}

