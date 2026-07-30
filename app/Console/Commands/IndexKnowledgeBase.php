<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\KnowledgeBaseArticle;
use App\Models\Embedding;

use App\Services\EmbeddingService;

class IndexKnowledgeBase extends Command
{
    /**
     * Command name
     */
    protected $signature = 'rag:index-kb';

    /**
     * Command description
     */
    protected $description = 'Generate semantic embeddings for all published Knowledge Base articles';

    /**
     * Execute the command.
     */
    public function handle(EmbeddingService $embeddingService)
    {
        $articles = KnowledgeBaseArticle::where('status', 'published')->get();

        if ($articles->isEmpty()) {

            $this->warn('No published Knowledge Base articles found.');

            return 0;
        }

        $this->info('Generating Knowledge Base embeddings...');

        $bar = $this->output->createProgressBar($articles->count());

        $bar->start();

        foreach ($articles as $article) {

            /*
            |---------------------------------------------
            | Combine all searchable fields
            |---------------------------------------------
            */

            $text = implode("\n\n", [

                $article->title,

                $article->summary,

                strip_tags($article->content),

            ]);

            /*
            |---------------------------------------------
            | Generate embedding
            |---------------------------------------------
            */

            $vector = $embeddingService->generate($text);

            if (!$vector) {

                $this->newLine();

                $this->error(
                    "Failed to generate embedding for article ID {$article->id}"
                );

                continue;
            }

            /*
            |---------------------------------------------
            | Save or Update embedding
            |---------------------------------------------
            */

            Embedding::updateOrCreate(

                [

                    'entity_type' => 'knowledge_base',

                    'entity_id' => $article->id,

                ],

                [

                    'model' => 'gemini-embedding-2',

                    'dimensions' => count($vector),

                    'embedding' => $vector,

                ]

            );

            $bar->advance();
        }

        $bar->finish();

        $this->newLine();

        $this->info('Knowledge Base indexing completed successfully.');

        return 0;
    }
}
