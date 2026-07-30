<?php

namespace App\Services;

use App\Models\KnowledgeBaseArticle;

class KnowledgeBaseSearchService
{
    
      //Search the Knowledge Base and return the best matching article.
     
    public function search(string $query)
    {
        $stopWords = [
            'the', 'is', 'are', 'a', 'an', 'to', 'of', 'for',
            'in', 'on', 'at', 'my', 'your', 'can', 'how',
            'what', 'where', 'when', 'why', 'do', 'does',
            'i', 'me', 'please'
        ];

        $keywords = collect(explode(' ', strtolower($query)))
            ->map(fn ($word) => trim($word))
            ->reject(fn ($word) => empty($word))
            ->reject(fn ($word) => in_array($word, $stopWords))
            ->unique()
            ->values();

        // No useful keywords
        if ($keywords->isEmpty()) {
            return null;
        }

        $articles = KnowledgeBaseArticle::where('status', 'published')->get();

        $bestArticle = null;
        $highestScore = 0;

        foreach ($articles as $article) {

            $score = 0;

            foreach ($keywords as $keyword) {

                if (stripos($article->title, $keyword) !== false) {
                    $score += 5;
                }

                if (!empty($article->summary) &&
                    stripos($article->summary, $keyword) !== false) {
                    $score += 3;
                }

                if (stripos($article->content, $keyword) !== false) {
                    $score += 2;
                }
            }

            if ($score > $highestScore) {
                $highestScore = $score;
                $bestArticle = $article;
            }
        }

        return $bestArticle;
    }
}


