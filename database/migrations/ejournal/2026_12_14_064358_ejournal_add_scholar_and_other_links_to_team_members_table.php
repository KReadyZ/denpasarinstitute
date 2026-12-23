<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Penambahan link Google Scholar & Others pada tabel ejournal_team_members.
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejournal_team_members', function (Blueprint $table): void {
            $table->string('google_scholar_url', 2048)->nullable()->after('orcid_url');
            $table->string('others_url', 2048)->nullable()->after('google_scholar_url');
        });
    }

    public function down(): void
    {
        Schema::table('ejournal_team_members', function (Blueprint $table): void {
            $table->dropColumn(['google_scholar_url', 'others_url']);
        });
    }
};

// [MODULE: EJOURNAL] — END
