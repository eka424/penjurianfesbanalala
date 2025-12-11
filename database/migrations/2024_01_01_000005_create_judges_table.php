<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('judges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('competition_id')->constrained()->onDelete('cascade');
            $table->string('field')->nullable(); // e.g., 'Vokal', 'Teknik', etc.
            $table->timestamps();

            $table->unique(['user_id', 'competition_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('judges');
    }
};