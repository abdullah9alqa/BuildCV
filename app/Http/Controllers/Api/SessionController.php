<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Cv\CvSessionStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\URL;

final class SessionController extends Controller
{
    public function __construct(
        private readonly CvSessionStore $store,
    ) {
    }

    public function create(): JsonResponse
    {
        $uuid = $this->store->create();

        return response()->json([
            'session_uuid' => $uuid,
            'expires_in_seconds' => CvSessionStore::TTL_SECONDS,
            'signed_urls' => $this->signedUrls($uuid),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function signedUrls(string $uuid): array
    {
        $ttl = now()->addHours(2);

        return [
            'step_1' => URL::temporarySignedRoute('cv.step1', $ttl, ['session_uuid' => $uuid]),
            'step_2' => URL::temporarySignedRoute('cv.step2', $ttl, ['session_uuid' => $uuid]),
            'step_3' => URL::temporarySignedRoute('cv.step3', $ttl, ['session_uuid' => $uuid]),
            'preview' => URL::temporarySignedRoute('cv.preview', $ttl, ['session_uuid' => $uuid]),
            'payment' => URL::temporarySignedRoute('cv.checkout', $ttl, ['session_uuid' => $uuid]),
            'download' => URL::temporarySignedRoute('cv.download', $ttl, ['session_uuid' => $uuid]),
        ];
    }
}

