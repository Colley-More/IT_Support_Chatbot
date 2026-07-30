<?php

namespace App\Services;

class SimilarityService
{
    /**
     * Calculate the cosine similarity between two embedding vectors.
     *
     * Returns 1.0 for identical meaning, 0.0 for unrelated, -1.0 for opposite
     * direction (rare with embeddings).
     */
    public function cosineSimilarity(array $vectorA, array $vectorB): float
    {
        if (count($vectorA) !== count($vectorB)) {
            return 0.0;
        }

        $dotProduct = 0.0;
        $magnitudeA = 0.0;
        $magnitudeB = 0.0;

        foreach ($vectorA as $index => $value) {
            $bValue = $vectorB[$index];
            $dotProduct += $value * $bValue;
            $magnitudeA += $value * $value;
            $magnitudeB += $bValue * $bValue;
        }

        $magnitudeA = sqrt($magnitudeA);
        $magnitudeB = sqrt($magnitudeB);

        if ($magnitudeA == 0 || $magnitudeB == 0) {
            return 0.0;
        }

        return $dotProduct / ($magnitudeA * $magnitudeB);
    }

    /**
     * Return true if the similarity score meets the minimum threshold.
     *
     * Rough guide: >= 0.90 excellent, >= 0.85 very good, >= 0.80 good,
     * >= 0.75 acceptable, < 0.75 no match.
     */
    public function passesThreshold(float $score, float $threshold = 0.75): bool
    {
        return $score >= $threshold;
    }
}
