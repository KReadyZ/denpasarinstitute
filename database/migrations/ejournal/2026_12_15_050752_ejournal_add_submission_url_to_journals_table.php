<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Penambahan kolom submission_url pada tabel ejournal_journals.
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ejournal_journals', function (Blueprint $table) {
            $table->string('submission_url', 2048)->nullable()->after('ojs_url');
        });
    }

    public function down(): void
    {
        Schema::table('ejournal_journals', function (Blueprint $table) {
            $table->dropColumn('submission_url');
        });
    }
};

// [MODULE: EJOURNAL] — END
