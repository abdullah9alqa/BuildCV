<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

final class OpenAiEnhancer implements AiEnhancer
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

        $response = $this->client()
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model,
                'temperature' => 0.3,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Rewrite the provided job description into a polished, professional, concise job description. Preserve meaning, remove redundancy, fix grammar, and keep it readable in bullet points.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $raw,
                    ],
                ],
            ])
            ->throw();

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $content = trim(Str::of($content)->replace("\r\n", "\n")->toString());

        if ($content === '') {
            throw new RuntimeException('AI provider returned an empty response.');
        }

        return $content;
    }

    private function client(): PendingRequest
    {
        return Http::timeout(30)
            ->withToken($this->apiKey)
            ->acceptJson();
    }
}

