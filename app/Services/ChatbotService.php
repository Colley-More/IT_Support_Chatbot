<?php

namespace App\Services;

class ChatbotService
{
    protected SemanticSearchService $semanticSearch;
    protected GeminiService $geminiService;
    protected GroqService $groqService;

    public function __construct(
        SemanticSearchService $semanticSearch,
        GeminiService $geminiService,
        GroqService $groqService
    ) {
        $this->semanticSearch = $semanticSearch;
        $this->geminiService = $geminiService;
        $this->groqService = $groqService;
    }

    /**
     * Complete RAG Pipeline
     *
     * 1. Semantic Search
     * 2. Build Context
     * 3. Gemini (Primary)
     * 4. Groq (Fallback)
     * 5. Determine whether a support ticket is needed
     */
    public function handle(string $question): array
    {
        /*
        |--------------------------------------------------------------------------
        | Step 1 — Semantic Search
        |--------------------------------------------------------------------------
        */

        $result = $this->semanticSearch->search($question);

        $context = $this->buildContext($result);

        /*
        |--------------------------------------------------------------------------
        | Step 2 — Context Found
        |--------------------------------------------------------------------------
        */

        if (!empty($context)) {

            /*
            |--------------------------------------------------------------------------
            | Gemini (Primary)
            |--------------------------------------------------------------------------
            */

            try {

                $reply = $this->geminiService->answer($question, $context);

                if (!empty($reply)) {

                    return [

                        'reply' => $reply,

                        'model' => 'gemini',

                        'context' => $context,

                        'needs_ticket' => false,

                    ];

                }

            } catch (\Throwable $e) {

                // Continue to Groq

            }

            /*
            |--------------------------------------------------------------------------
            | Groq (Fallback)
            |--------------------------------------------------------------------------
            */

            try {

                $reply = $this->groqService->answer($question, $context);

                if (!empty($reply)) {

                    return [

                        'reply' => $reply,

                        'model' => 'groq',

                        'context' => $context,

                        'needs_ticket' => false,

                    ];

                }

            } catch (\Throwable $e) {

                // Continue to fallback

            }

            /*
            |--------------------------------------------------------------------------
            | Both AI Providers Failed
            |--------------------------------------------------------------------------
            */

            return [

                'reply' => "I found a relevant Knowledge Base article, but I couldn't generate an AI response at the moment. You may create a support ticket so an IT support agent can assist you.",

                'model' => 'fallback',

                'context' => $context,

                'needs_ticket' => true,

            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Step 3 — No Semantic Match Found
        |--------------------------------------------------------------------------
        */

        return [

            'reply' => "I couldn't find a relevant answer in the Knowledge Base or FAQs. Would you like to create a support ticket so an IT support agent can assist you?",

            'model' => 'fallback',

            'context' => '',

            'needs_ticket' => true,

        ];
    }

    /**
     * Convert Semantic Search Result into Context
     */
    private function buildContext(?array $result): string
    {
        if (empty($result)) {
            return '';
        }

        $context = '';

        if (isset($result['type'], $result['data'])) {

            switch ($result['type']) {

                case 'faq':

                    $context .=
                        "FAQ\n\n" .
                        "Question:\n" .
                        $result['data']->question .
                        "\n\nAnswer:\n" .
                        $result['data']->answer;

                    break;

                case 'knowledge_base':

                    $context .=
                        "Knowledge Base Article\n\n" .
                        "Title:\n" .
                        $result['data']->title .
                        "\n\n";

                    if (!empty($result['data']->summary)) {

                        $context .=
                            "Summary:\n" .
                            $result['data']->summary .
                            "\n\n";

                    }

                    $context .=
                        "Content:\n" .
                        strip_tags($result['data']->content);

                    break;
            }
        }

        return trim($context);
    }
}
