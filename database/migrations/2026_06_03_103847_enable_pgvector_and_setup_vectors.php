<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            // Enable the pgvector extension
            DB::statement('CREATE EXTENSION IF NOT EXISTS vector;');

            // Re-create the embedding column as a native vector column
            // We drop it first to avoid collision and recreate it as vector(3072)
            Schema::table('notes', function (Blueprint $table) {
                $table->dropColumn('embedding');
            });

            DB::statement('ALTER TABLE notes ADD COLUMN embedding vector(3072) NULL;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            Schema::table('notes', function (Blueprint $table) {
                $table->dropColumn('embedding');
            });

            Schema::table('notes', function (Blueprint $table) {
                $table->json('embedding')->nullable();
            });

            DB::statement('DROP EXTENSION IF EXISTS vector;');
        }
    }
};
