<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Tabel kategori bidang ilmu untuk modul E-Journal (single DB).
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ejournal_categories')) {
            Schema::create('ejournal_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_categories');
    }
};

// [MODULE: EJOURNAL] — END
