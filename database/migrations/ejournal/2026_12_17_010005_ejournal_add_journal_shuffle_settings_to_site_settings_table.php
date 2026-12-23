<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Penambahan pengaturan shuffle jurnal pada tabel ejournal_site_settings.
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejournal_site_settings', function (Blueprint $table): void {
            $table->boolean('journal_shuffle_on_load')->default(true)->after('manager_url');
            $table->boolean('journal_auto_shuffle')->default(true)->after('journal_shuffle_on_load');
            $table->unsignedSmallInteger('journal_shuffle_interval_seconds')->default(5)->after('journal_auto_shuffle');
        });
    }

    public function down(): void
    {
        Schema::table('ejournal_site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'journal_shuffle_on_load',
                'journal_auto_shuffle',
                'journal_shuffle_interval_seconds',
            ]);
        });
    }
};

// [MODULE: EJOURNAL] — END
