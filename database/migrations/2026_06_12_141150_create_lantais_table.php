<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lantais', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gedung_id')
                  ->constrained('gedungs')
                  ->cascadeOnDelete();

            $table->string('nama');
            $table->integer('nomor_lantai');

            $table->integer('harga');
            $table->integer('kapasitas');

            $table->text('deskripsi')->nullable();

            $table->string('foto')->nullable();

            $table->enum('status', [
                'tersedia',
                'tidak_tersedia'
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lantais');
    }
};