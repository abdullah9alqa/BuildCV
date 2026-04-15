<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

final class GeminiEnhancer implements AiEnhancer
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $model,
    ) {
    }

    public function enhanceJobDescription(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            throw new RuntimeException('Job description is empty.');
        }

        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            $this->model
        );

        $response = $this->client()
            ->post($url, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            [
                                'text' => "Rewrite the job description into a polished, professional, concise version suitable for a CV builder. Use bullet points where appropriate.\n\nRAW:\n".$raw,
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                ],
            ])
            ->throw();

        $text = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
        $text = trim(Str::of($text)->replace("\r\n", "\n")->toString());

        if ($text === '') {
            throw new RuntimeException('AI provider returned an empty response.');
        }

        return $text;
    }

    private function client(): PendingRequest
    {
        return Http::timeout(30)
            ->acceptJson()
            ->withQueryParameters(['key' => $this->apiKey]);
    }
}

