<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EmbeddingService
{
    /**
     * Generate semantic embedding using Gemini.
     */
    public function generate(string $text): ?array
    {
        $apiKey = config('services.gemini.key');

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-embedding-2:embedContent?key={$apiKey}";

        $response = Http::timeout(60)
            ->post($url, [

                'model' => 'models/gemini-embedding-2',

                'content' => [

                    'parts' => [

                        [
                            'text' => $text
                        ]

                    ]

                ]

            ]);

        if (!$response->successful()) {
            \Illuminate\Support\Facades\Log::warning('Gemini Embedding API failed: ' . $response->status() . ' - ' . $response->body());
            return null;
        }

        return $response->json('embedding.values');
    }
}
