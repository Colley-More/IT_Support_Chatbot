<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GroqService
{
    /**
     * Generate an AI response using Groq.
     */
    public function answer(
        string $question,
        string $context
    ): ?string
    {
        $apiKey = config('services.groq.key');

        $prompt = <<<PROMPT
You are AIMSOFT AI IT Support Assistant.

Use ONLY the retrieved context below.

Rules:

- Never invent information.
- Answer only from the supplied context.
- If the answer is not available, say:

"I couldn't find a reliable solution in the knowledge base."

- If there are steps, explain them clearly.
- Be concise and professional.

Knowledge Base Context:

{$context}

User Question:

{$question}

Answer:
PROMPT;

        $response = Http::withHeaders([

            'Authorization' => 'Bearer '.$apiKey,

            'Content-Type' => 'application/json',

        ])->timeout(60)

        ->post(

            'https://api.groq.com/openai/v1/chat/completions',

            [

                'model' => 'llama-3.3-70b-versatile',

                'messages' => [

                    [

                        'role' => 'system',

                        'content' =>

                            'You are an IT Support AI Assistant.',

                    ],

                    [

                        'role' => 'user',

                        'content' => $prompt,

                    ],

                ],

                'temperature' => 0.2,

                'max_tokens' => 700,

            ]

        );

        
         //Debug Errors
        

        if (!$response->successful()) {
            \Illuminate\Support\Facades\Log::warning('Groq API request failed: ' . $response->status() . ' - ' . $response->body());
            return null;
        }

        return data_get(

            $response->json(),

            'choices.0.message.content'

        );
    }
}
