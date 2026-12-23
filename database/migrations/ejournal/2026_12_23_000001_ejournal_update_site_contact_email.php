<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Sinkronisasi email kontak resmi pada tabel ejournal_site_settings.
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ejournal_site_settings')) {
            DB::table('ejournal_site_settings')->update([
                'email' => 'partners@denpasarinstitute.com',
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};

// [MODULE: EJOURNAL] — END
