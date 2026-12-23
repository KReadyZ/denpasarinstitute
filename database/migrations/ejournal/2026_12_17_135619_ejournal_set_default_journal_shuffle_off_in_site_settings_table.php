<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Set default shuffle jurnal menjadi false pada ejournal_site_settings.
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejournal_site_settings', function (Blueprint $table): void {
            $table->boolean('journal_shuffle_on_load')->default(false)->change();
            $table->boolean('journal_auto_shuffle')->default(false)->change();
        });

        DB::table('ejournal_site_settings')->update([
            'journal_shuffle_on_load' => false,
            'journal_auto_shuffle' => false,
        ]);
    }

    public function down(): void
    {
        Schema::table('ejournal_site_settings', function (Blueprint $table): void {
            $table->boolean('journal_shuffle_on_load')->default(true)->change();
            $table->boolean('journal_auto_shuffle')->default(true)->change();
        });

        DB::table('ejournal_site_settings')->update([
            'journal_shuffle_on_load' => true,
            'journal_auto_shuffle' => true,
        ]);
    }
};

// [MODULE: EJOURNAL] — END
