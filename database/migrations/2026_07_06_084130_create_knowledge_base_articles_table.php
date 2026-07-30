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
        Schema::create('knowledge_base_articles', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('title');
            $table->foreignId('category_id')->constrained('knowledge_base_categories')->onDelete('cascade');
            $table->string('slug')->unique();
            $table->text('summary');
            $table->longText('content');
             $table->enum('status', ['draft', 'published'])->default('draft');
             $table->unsignedInteger('views')->default(0);
            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_base_articles');
    }
};
