<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'ejournal';

    public function up(): void
    {
        if (Schema::connection('ejournal')->hasTable('site_settings')) {
            DB::connection('ejournal')->table('site_settings')->update([
                'email' => 'partners@denpasarinstitute.com',
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};
