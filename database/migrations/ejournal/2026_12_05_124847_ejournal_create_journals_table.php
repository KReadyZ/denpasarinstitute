<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Tabel daftar jurnal untuk modul E-Journal (single DB).
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ejournal_journals')) {
            Schema::create('ejournal_journals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('ejournal_categories')->nullOnDelete();
                $table->string('code')->unique();
                $table->string('title');
                $table->text('description');
                $table->string('issn')->nullable();
                $table->string('cover')->nullable();
                $table->string('ojs_url', 2048)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_journals');
    }
};

// [MODULE: EJOURNAL] — END
