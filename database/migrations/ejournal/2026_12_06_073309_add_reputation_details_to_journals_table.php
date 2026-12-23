<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'ejournal';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('ejournal')->table('journals', function (Blueprint $table) {
            $table->boolean('is_reputable')->default(false)->after('ojs_url');
            $table->string('publisher')->nullable()->after('issn');
            $table->string('official_email')->nullable()->after('publisher');
            $table->json('indexing_links')->nullable()->after('official_email');
            $table->string('journal_url', 2048)->nullable()->after('indexing_links');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('ejournal')->table('journals', function (Blueprint $table) {
            $table->dropColumn(['is_reputable', 'publisher', 'official_email', 'indexing_links', 'journal_url']);
        });
    }
};
