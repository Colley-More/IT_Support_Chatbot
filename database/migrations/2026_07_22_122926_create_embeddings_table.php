<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('embeddings', function (Blueprint $table) {

            $table->id();

            // faq or knowledge_base
            $table->string('entity_type');

            // ID of FAQ or Knowledge Base article
            $table->unsignedBigInteger('entity_id');

            // Embedding returned by Gemini
            $table->longText('embedding');

            $table->timestamps();

            $table->unique([
                'entity_type',
                'entity_id'
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('embeddings');
    }
};
