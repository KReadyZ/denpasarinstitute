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
        Schema::connection('ejournal')->create('partners', function (Blueprint $table) {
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('ejournal')->dropIfExists('partners');
    }
};
