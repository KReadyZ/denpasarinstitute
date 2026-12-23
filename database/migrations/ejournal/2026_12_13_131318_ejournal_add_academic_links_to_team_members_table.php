<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Penambahan link SINTA, Scopus, ORCID pada tabel ejournal_team_members.
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejournal_team_members', function (Blueprint $table): void {
            $table->string('sinta_url', 2048)->nullable()->after('photo');
            $table->string('scopus_url', 2048)->nullable()->after('sinta_url');
            $table->string('orcid_url', 2048)->nullable()->after('scopus_url');
        });
    }

    public function down(): void
    {
        Schema::table('ejournal_team_members', function (Blueprint $table): void {
            $table->dropColumn(['sinta_url', 'scopus_url', 'orcid_url']);
        });
    }
};

// [MODULE: EJOURNAL] — END
