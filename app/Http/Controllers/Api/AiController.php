<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

final class AiController extends Controller
{
    public function enhance(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'raw' => ['required', 'string', 'max:20000'],
        ]);

        $raw = (string) $validated['raw'];

        $apiKey = (string) env('GEMINI_API_KEY', '');
        $model = (string) env('GEMINI_MODEL', 'gemini-flash-latest');

        if ($apiKey === '') {
            return response()->json([
                'message' => 'Gemini API key is not configured.',
            ], 500);
        }

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        [
                            'text' => implode("\n\n", [
                                'You are a professional CV expert. Rewrite the input text to be professional and suitable for a resume.',
                                'Input:',
                                $raw,
                            ]),
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.3,
            ],
        ];

        try {
            $enhanced = $this->callGemini($apiKey, $model, $payload);
        } catch (RequestException $e) {
            // Common cause: .env points to a model that isn't available for your API version/key.
            $status = $e->response?->status();
            if ($status === 404 && $model !== 'gemini-flash-latest') {
                try {
                    $enhanced = $this->callGemini($apiKey, 'gemini-flash-latest', $payload);
                } catch (Throwable $e2) {
                    return response()->json([
                        'message' => 'AI enhancement failed.',
                        'error' => $e2->getMessage(),
                    ], 502);
                }
            } else {
                return response()->json([
                    'message' => 'AI enhancement failed.',
                    'error' => $e->getMessage(),
                ], 502);
            }
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'AI enhancement failed.',
                'error' => $e->getMessage(),
            ], 502);
        }

        return response()->json([
            'original' => $raw,
            'enhanced' => $enhanced,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function callGemini(string $apiKey, string $model, array $payload): string
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $response = $this->client($apiKey)
            ->post($url, $payload)
            ->throw();

        $enhanced = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
        $enhanced = trim(str_replace("\r\n", "\n", $enhanced));

        if ($enhanced === '') {
            throw new \RuntimeException('AI provider returned an empty response.');
        }

        return $enhanced;
    }

    private function client(string $apiKey): PendingRequest
    {
        return Http::timeout(30)
            ->acceptJson()
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
            ]);
    }
}

