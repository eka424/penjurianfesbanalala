<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->integer('order_number');
            $table->string('institution')->nullable();
            $table->boolean('is_current')->default(false);
            $table->boolean('is_disqualified')->default(false);
            $table->timestamps();

            $table->unique(['competition_id', 'order_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};