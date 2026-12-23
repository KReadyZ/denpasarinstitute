<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'ejournal';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('ejournal')->table('site_settings', function (Blueprint $table): void {
            $table->json('hero_slides')->nullable()->after('banner');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('ejournal')->table('site_settings', function (Blueprint $table): void {
            $table->dropColumn('hero_slides');
        });
    }
};
