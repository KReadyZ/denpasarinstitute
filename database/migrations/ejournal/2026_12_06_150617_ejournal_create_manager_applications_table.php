<?php

// =========================================================================
// [MODULE: EJOURNAL] — BEGIN
// Tabel pendaftaran pengelola jurnal untuk modul E-Journal (single DB).
// =========================================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ejournal_manager_applications')) {
            Schema::create('ejournal_manager_applications', function (Blueprint $table) {
                $table->id();
                $table->string('full_name');
                $table->string('whatsapp', 50);
                $table->string('affiliation')->nullable();
                $table->string('email')->nullable();
                $table->text('address')->nullable();
                $table->string('field_of_study')->nullable();
                $table->boolean('has_editorial_experience')->nullable();
                $table->json('roles')->nullable();
                $table->json('journals')->nullable();
                $table->text('short_profile')->nullable();
                $table->string('photo_path')->nullable();
                $table->string('orcid_id', 100)->nullable();
                $table->string('sinta_id', 100)->nullable();
                $table->string('scopus_id', 100)->nullable();
                $table->string('google_scholar_id', 100)->nullable();
                $table->boolean('willing_to_be_listed');
                $table->string('statement_letter_path')->nullable();
                $table->string('cv_path')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_manager_applications');
    }
};

// [MODULE: EJOURNAL] — END
