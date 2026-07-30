<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\FAQ;
use App\Models\Embedding;

use App\Services\EmbeddingService;

class IndexFAQs extends Command
{
    protected $signature = 'rag:index-faqs';

    protected $description = 'Generate FAQ embeddings';

    public function handle(EmbeddingService $embeddingService)
    {
        $faqs = FAQ::where('status','published')->get();

        $bar = $this->output->createProgressBar($faqs->count());

        $bar->start();

        foreach($faqs as $faq){

            $vector = $embeddingService->generate(

                $faq->question."\n".$faq->answer

            );

            if(!$vector){

                continue;

            }

            Embedding::updateOrCreate(

                [

                    'entity_type'=>'faq',

                    'entity_id'=>$faq->id

                ],

                [

                    'model'=>'gemini-embedding-2',

                    'dimensions'=>count($vector),

                    'embedding'=>$vector

                ]

            );

            $bar->advance();

        }

        $bar->finish();

        $this->newLine();

        $this->info("FAQ indexing completed.");

    }
}
