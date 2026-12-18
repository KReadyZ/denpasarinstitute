<?php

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

        if (! Schema::hasTable('ejournal_journals')) {
            Schema::create('ejournal_journals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('ejournal_categories')->nullOnDelete();
                $table->string('code')->unique();
                $table->string('title');
                $table->text('description');
                $table->string('issn')->nullable();
                $table->string('publisher')->nullable();
                $table->string('official_email')->nullable();
                $table->json('indexing_links')->nullable();
                $table->string('journal_url', 2048)->nullable();
                $table->string('cover')->nullable();
                $table->string('ojs_url', 2048)->nullable();
                $table->string('submission_url', 2048)->nullable();
                $table->boolean('is_reputable')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ejournal_proceedings')) {
            Schema::create('ejournal_proceedings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('ejournal_categories')->nullOnDelete();
                $table->string('code')->unique();
                $table->string('title');
                $table->text('description');
                $table->string('isbn_issn')->nullable();
                $table->string('organizer')->nullable();
                $table->string('event_date')->nullable();
                $table->string('location')->nullable();
                $table->string('publisher')->nullable();
                $table->json('indexing_links')->nullable();
                $table->string('detail_url', 2048)->nullable();
                $table->string('proceeding_url', 2048)->nullable();
                $table->string('cover')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ejournal_team_members')) {
            Schema::create('ejournal_team_members', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('initials', 4);
                $table->string('institution');
                $table->string('journals')->nullable();
                $table->string('role');
                $table->string('photo')->nullable();
                $table->string('sinta_url', 2048)->nullable();
                $table->string('scopus_url', 2048)->nullable();
                $table->string('orcid_url', 2048)->nullable();
                $table->string('google_scholar_url', 2048)->nullable();
                $table->string('others_url', 2048)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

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
                $table->boolean('willing_to_be_listed')->default(true);
                $table->string('statement_letter_path')->nullable();
                $table->string('cv_path')->nullable();
                $table->timestamps();
            });
        }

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

        if (! Schema::hasTable('ejournal_site_settings')) {
            Schema::create('ejournal_site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('site_name')->default('Denpasar Institute');
                $table->string('tagline')->default('Research & Innovation');
                $table->string('hero_title')->default('E-Journal Denpasar Institute');
                $table->string('hero_subtitle')->default('Portal Resmi Jurnal Ilmiah & Publikasi Akademik Denpasar Institute');
                $table->string('hero_note')->default('Dikelola oleh akademisi, peneliti dan mahasiswa seluruh Indonesia.');
                $table->string('logo')->nullable();
                $table->string('banner')->nullable();
                $table->json('hero_slides')->nullable();
                $table->string('email')->default('info@denpasarinstitute.id');
                $table->string('location')->default('Denpasar, Bali Indonesia');
                $table->text('footer_description')->nullable();
                $table->text('footer_note')->nullable();
                $table->string('submission_url', 2048)->nullable();
                $table->string('member_url', 2048)->nullable();
                $table->string('manager_url', 2048)->nullable();
                $table->boolean('journal_shuffle_on_load')->default(false);
                $table->boolean('journal_auto_shuffle')->default(false);
                $table->unsignedSmallInteger('journal_shuffle_interval_seconds')->default(5);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ejournal_site_settings');
        Schema::dropIfExists('ejournal_partners');
        Schema::dropIfExists('ejournal_portal_links');
        Schema::dropIfExists('ejournal_manager_applications');
        Schema::dropIfExists('ejournal_team_members');
        Schema::dropIfExists('ejournal_proceedings');
        Schema::dropIfExists('ejournal_journals');
        Schema::dropIfExists('ejournal_categories');
    }
};
