<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lantai_fasilitas', function (Blueprint $table) {

            $table->id();

            $table->foreignId('lantai_id')
                  ->constrained('lantais')
                  ->cascadeOnDelete();

            $table->foreignId('fasilitas_id')
                  ->constrained('fasilitas')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lantai_fasilitas');
    }
};