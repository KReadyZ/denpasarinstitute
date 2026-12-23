<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Tabel link navigasi & sosial portal modul E-Journal (single DB).
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ejournal_portal_links')) {
            Schema::create('ejournal_portal_links', function (Blueprint $table) {
                $table->id();
                $table->string('label');
                $table->string('url', 2048);
                $table->string('placement');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_portal_links');
    }
};

// [MODULE: EJOURNAL] — END
