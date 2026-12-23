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
        Schema::connection('ejournal')->create('team_members', function (Blueprint $table) {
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('ejournal')->dropIfExists('team_members');
    }
};
