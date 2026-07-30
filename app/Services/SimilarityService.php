<?php

namespace App\Services;

class SimilarityService
{
    /**
     * Calculate the Cosine Similarity between two embedding vectors.
     *
     * Returns:
     * 1.0  = Identical meaning
     * 0.0  = Completely unrelated
     * -1.0 = Opposite direction (rare with embeddings)
     */
    public function cosineSimilarity(array $vectorA, array $vectorB): float
    {
        // Ensure both vectors have the same dimensions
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

        // Prevent division by zero
        if ($magnitudeA == 0 || $magnitudeB == 0) {
            return 0.0;
        }

        return $dotProduct / ($magnitudeA * $magnitudeB);
    }

    /**
     * Determine whether a similarity score is acceptable.
     *
     * Recommended thresholds:
     *
     * >= 0.90 Excellent
     * >= 0.85 Very Good
     * >= 0.80 Good
     * >= 0.75 Acceptable
     * < 0.75 No Match
     */
    public function passesThreshold(float $score, float $threshold = 0.75): bool
    {
        return $score >= $threshold;
    }
}
