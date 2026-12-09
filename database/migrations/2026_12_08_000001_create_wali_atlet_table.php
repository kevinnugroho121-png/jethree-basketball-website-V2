<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wali_atlet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('atlet_id')->constrained('atlets')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'atlet_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wali_atlet');
    }
};
