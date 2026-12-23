<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Tabel tim pengelola (editor & reviewer) untuk modul E-Journal (single DB).
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ejournal_team_members')) {
            Schema::create('ejournal_team_members', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('initials', 4);
                $table->string('institution');
                $table->string('journals')->nullable();
                $table->string('role');
                $table->string('photo')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_team_members');
    }
};

// [MODULE: EJOURNAL] — END
