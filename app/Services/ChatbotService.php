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
        $this->geminiService  = $geminiService;
        $this->groqService    = $groqService;
    }

    /**
     * Full RAG pipeline: semantic search → Gemini → Groq fallback → ticket escalation.
     */
    public function handle(string $question): array
    {
        $result  = $this->semanticSearch->search($question);
        $context = $this->buildContext($result);

        if (!empty($context)) {
            // Try Gemini first
            try {
                $reply = $this->geminiService->answer($question, $context);

                if (!empty($reply)) {
                    return [
                        'reply'        => $reply,
                        'model'        => 'gemini',
                        'context'      => $context,
                        'needs_ticket' => false,
                    ];
                }
            } catch (\Throwable $e) {
                // Fall through to Groq
            }

            // Groq fallback
            try {
                $reply = $this->groqService->answer($question, $context);

                if (!empty($reply)) {
                    return [
                        'reply'        => $reply,
                        'model'        => 'groq',
                        'context'      => $context,
                        'needs_ticket' => false,
                    ];
                }
            } catch (\Throwable $e) {
                // Fall through to static fallback
            }

            // Both AI providers failed
            return [
                'reply'        => "No Answer found please create ticket",
                'model'        => 'fallback',
                'context'      => $context,
                'needs_ticket' => true,
            ];
        }

        // No semantic or keyword match found
        return [
            'reply'        => "No Answer found please create ticket",
            'model'        => 'fallback',
            'context'      => '',
            'needs_ticket' => true,
        ];
    }

    /**
     * Build a plain-text context string from a semantic search result.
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
                    $context .= "FAQ\n\nQuestion:\n"
                        . $result['data']->question
                        . "\n\nAnswer:\n"
                        . $result['data']->answer;
                    break;

                case 'knowledge_base':
                    $context .= "Knowledge Base Article\n\nTitle:\n"
                        . $result['data']->title
                        . "\n\n";

                    if (!empty($result['data']->summary)) {
                        $context .= "Summary:\n" . $result['data']->summary . "\n\n";
                    }

                    $context .= "Content:\n" . strip_tags($result['data']->content);
                    break;
            }
        }

        return trim($context);
    }
}
