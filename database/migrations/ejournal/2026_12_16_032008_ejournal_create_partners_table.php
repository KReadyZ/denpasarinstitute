<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Tabel mitra (partners) khusus modul E-Journal (single DB).
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ejournal_partners')) {
            Schema::create('ejournal_partners', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('category')->default('MITRA INDUSTRI');
                $table->unsignedTinyInteger('row_number')->default(1);
                $table->string('logo')->nullable();
                $table->string('url', 2048)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_partners');
    }
};

// [MODULE: EJOURNAL] — END
