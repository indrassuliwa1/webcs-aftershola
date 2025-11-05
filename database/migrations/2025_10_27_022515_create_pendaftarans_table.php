<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pendaftarans', function (Blueprint $table) {
        $table->id(); // ID unik
        
        // --- Data dari Halaman 1 ---
        $table->string('nama_wali');
        $table->integer('jumlah_peserta');
        $table->string('nama_kelas');
        $table->decimal('harga', 15, 2)->nullable(); // Total harga
        $table->text('alamat')->nullable();
        $table->string('email');
        $table->string('whatsapp');
        
        // --- Data dari Halaman 2 ---
        $table->decimal('jumlah_bayar', 15, 2)->nullable(); // Jumlah yg dibayar
        $table->string('bukti_pembayaran')->nullable(); // Path/lokasi file bukti
        
        // Status untuk admin
        $table->string('status')->default('pending'); // pending, completed, rejected
        
        $table->timestamps(); // created_at dan updated_at
    });
}
};
