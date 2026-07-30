<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds the missing unique constraint on the 'name' column
     * of the f_a_q_categories table.
     */
    public function up(): void
    {
        Schema::table('f_a_q_categories', function (Blueprint $table) {
            $table->string('name')->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('f_a_q_categories', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });
    }
};
