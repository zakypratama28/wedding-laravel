<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected string $endpoint;
    protected string $apiKey;
    protected string $defaultModel;
    protected int $timeout;
    protected bool $verifySsl;
    protected float $temperature;
    protected int $maxTokens;

    public function __construct()
    {
        $this->endpoint     = rtrim(config('ai.endpoint', ''), '/');
        $this->apiKey       = config('ai.api_key', '');
        $this->defaultModel = config('ai.default_model', 'ag/gemini-3-flash');
        $this->timeout      = (int) config('ai.timeout', 120);
        $this->verifySsl    = (bool) config('ai.verify_ssl', true);
        $this->temperature  = (float) config('ai.temperature', 0.7);
        $this->maxTokens    = (int) config('ai.max_tokens', 4000);
    }

    public function chat(string $model, string $message): array
    {
        $model = $model ?: $this->defaultModel;

        try {
            $response = Http::withToken($this->apiKey)
                ->withOptions(['verify' => $this->verifySsl])
                ->timeout($this->timeout)
                ->post($this->endpoint . '/chat/completions', [
                    'model'       => $model,
                    'messages'    => [
                        ['role' => 'user', 'content' => $message],
                    ],
                    'temperature' => $this->temperature,
                    'max_tokens'  => $this->maxTokens,
                ]);

            if ($response->failed()) {
                return [
                    'reply' => null,
                    'model' => $model,
                    'error' => 'API error: ' . $response->status() . ' — ' . $response->body(),
                ];
            }

            $data  = $response->json();
            $reply = $data['choices'][0]['message']['content'] ?? null;

            return [
                'reply' => $reply,
                'model' => $data['model'] ?? $model,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::error('AIService::chat error', ['message' => $e->getMessage()]);

            return [
                'reply' => null,
                'model' => $model,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function models(): array
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->withOptions(['verify' => $this->verifySsl])
                ->timeout(30)
                ->get($this->endpoint . '/models');

            if ($response->failed()) {
                return [];
            }

            return collect($response->json('data', []))
                ->pluck('id')
                ->sort()
                ->values()
                ->all();
        } catch (\Throwable $e) {
            Log::error('AIService::models error', ['message' => $e->getMessage()]);
            return [];
        }
    }
}
