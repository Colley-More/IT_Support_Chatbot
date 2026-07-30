<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('embeddings', function (Blueprint $table) {

            $table->string('model')
                  ->default('gemini-embedding-2')
                  ->after('entity_id');

            $table->integer('dimensions')
                  ->default(3072)
                  ->after('model');

        });
    }

    public function down(): void
    {
        Schema::table('embeddings', function (Blueprint $table) {

            $table->dropColumn([
                'model',
                'dimensions'
            ]);

        });
    }
};
