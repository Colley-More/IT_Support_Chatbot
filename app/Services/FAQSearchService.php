<?php

namespace App\Services;

use App\Models\FAQ;

class FAQSearchService
{
    
     //Search the FAQ database.
    
    public function search(string $query)
    {
        // First try an exact LIKE search
        $faq = FAQ::where('status', 'published')
            ->where(function ($q) use ($query) {

                $q->where('question', 'LIKE', "%{$query}%")
                  ->orWhere('answer', 'LIKE', "%{$query}%");

            })
            ->first();

        if ($faq) {
            return $faq;
        }

        
        
         //Keyword Search
        
        

     $keywords = array_filter(
            preg_split('/\s+/', strtolower($query))
        );

        $faqs = FAQ::where('status', 'published')->get();

        foreach ($faqs as $faq) {

            $question = strtolower($faq->question);
            $answer   = strtolower($faq->answer);

            foreach ($keywords as $word) {

                if (
                    str_contains($question, $word) ||
                    str_contains($answer, $word)
                ) {
                    return $faq;
                }

            }
        }

        return null;
    }
}
