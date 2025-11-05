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
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique(); // Untuk URL (cth: /berita/tips-karir-baru)
            $table->string('gambar_path');   // Path ke gambar
            $table->text('ringkasan');      // Teks pendek untuk di card
            $table->longText('isi');        // Isi berita lengkap
            $table->string('penulis')->nullable()->default('Admin AfterSchola');
            $table->timestamps(); // Kapan dibuat
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beritas');
    }
};
