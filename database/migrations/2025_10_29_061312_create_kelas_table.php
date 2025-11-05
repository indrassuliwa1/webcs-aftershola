<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas'); // e.g., Full-Stack Web Developer
            $table->string('slug')->unique(); // For clean URLs, e.g., full-stack-web-developer
            $table->text('deskripsi_singkat'); // Short description for the card
            $table->longText('deskripsi_lengkap')->nullable(); // Full details for the detail page
            $table->decimal('harga', 15, 2); // Price
            $table->string('gambar_path'); // Path to the image
            $table->string('durasi')->nullable(); // e.g., 3 Bulan
            $table->text('materi')->nullable(); // List of topics covered
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('kelas'); }
};
