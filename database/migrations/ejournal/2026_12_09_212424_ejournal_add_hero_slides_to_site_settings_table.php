<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Penambahan kolom hero_slides pada tabel ejournal_site_settings.
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejournal_site_settings', function (Blueprint $table): void {
            $table->json('hero_slides')->nullable()->after('banner');
        });
    }

    public function down(): void
    {
        Schema::table('ejournal_site_settings', function (Blueprint $table): void {
            $table->dropColumn('hero_slides');
        });
    }
};

// [MODULE: EJOURNAL] — END
