<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    /**
     * Generate an AI response using retrieved RAG context.
     */
    public function answer(string $question, string $context): ?string
    {
        $apiKey = config('services.gemini.key');

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}";

        $prompt = <<<PROMPT
You are AIMSOFT AI IT Support Assistant.

You must answer ONLY using the provided context.

Rules:
- Do not invent information.
- If the answer is in the context, explain it clearly.
- If multiple pieces of context are relevant, combine them.
- If the answer cannot be found in the context, reply:
"I couldn't find a reliable solution in the knowledge base."

Knowledge Base Context:

{$context}

User Question:

{$question}

Provide a professional IT support answer.
PROMPT;

        $response = Http::timeout(60)->post($url, [

            'contents' => [

                [

                    'parts' => [

                        [

                            'text' => $prompt

                        ]

                    ]

                ]

            ]

        ]);

        
         //Debug API Errors
        

        if (!$response->successful()) {
            \Illuminate\Support\Facades\Log::warning('Gemini API request failed: ' . $response->status() . ' - ' . $response->body());
            return null;
        }

        $data = $response->json();

        return data_get(
            $data,
            'candidates.0.content.parts.0.text'
        );
    }
}
