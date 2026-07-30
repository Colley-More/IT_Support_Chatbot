<?php

namespace App\Services;

use App\Models\Embedding;
use App\Models\FAQ;
use App\Models\KnowledgeBaseArticle;

class SemanticSearchService
{
    protected EmbeddingService $embeddingService;
    protected SimilarityService $similarityService;
    protected FAQSearchService $faqSearchService;
    protected KnowledgeBaseSearchService $kbSearchService;

    public function __construct(
        EmbeddingService $embeddingService,
        SimilarityService $similarityService,
        FAQSearchService $faqSearchService,
        KnowledgeBaseSearchService $kbSearchService
    ) {
        $this->embeddingService = $embeddingService;
        $this->similarityService = $similarityService;
        $this->faqSearchService = $faqSearchService;
        $this->kbSearchService = $kbSearchService;
    }

    
     // Search both FAQ and Knowledge Base semantically, falling back to keyword search on quota error or weak score.

    public function search(string $question): ?array
    {
        
         //Step 1. Try Semantic Embedding Vector Search
        
        $questionVector = $this->embeddingService->generate($question);

        if ($questionVector) {
            $embeddings = Embedding::all();
            $bestEmbedding = null;
            $highestScore = 0;

            foreach ($embeddings as $embedding) {
                $score = $this->similarityService->cosineSimilarity(
                    $questionVector,
                    $embedding->embedding
                );

                if ($score > $highestScore) {
                    $highestScore = $score;
                    $bestEmbedding = $embedding;
                }
            }

            if ($bestEmbedding && $this->similarityService->passesThreshold($highestScore)) {
                if ($bestEmbedding->entity_type === 'faq') {
                    $faq = FAQ::find($bestEmbedding->entity_id);
                    if ($faq) {
                        return [
                            'type'  => 'faq',
                            'data'  => $faq,
                            'score' => $highestScore,
                        ];
                    }
                }

                if ($bestEmbedding->entity_type === 'knowledge_base') {
                    $article = KnowledgeBaseArticle::find($bestEmbedding->entity_id);
                    if ($article) {
                        return [
                            'type'  => 'knowledge_base',
                            'data'  => $article,
                            'score' => $highestScore,
                        ];
                    }
                }
            }
        }

        
        // Step 2. Fallback to Keyword Search (if embedding fails/quota hit or score weak)
        
        $faqMatch = $this->faqSearchService->search($question);
        if ($faqMatch) {
            return [
                'type'  => 'faq',
                'data'  => $faqMatch,
                'score' => 0.5,
            ];
        }

        $kbMatch = $this->kbSearchService->search($question);
        if ($kbMatch) {
            return [
                'type'  => 'knowledge_base',
                'data'  => $kbMatch,
                'score' => 0.5,
            ];
        }

        return null;
    }
}
