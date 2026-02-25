<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('conferences', function (Blueprint $table) {
    $table->id();
    $table->string('title')->nullable();
    $table->dateTime('start_date')->nullable();
    $table->dateTime('end_date')->nullable();
    $table->foreignId('id_team')
          ->nullable()
          ->constrained('team')
          ->nullOnDelete();
    $table->foreignId('id_player')
          ->nullable()
          ->constrained('player')
          ->nullOnDelete();
    $table->unsignedBigInteger('id_coach')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conferences');
    }
};
