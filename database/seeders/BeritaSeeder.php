<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita; // <-- Import model

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        Berita::truncate(); // Hapus berita lama (opsional)

        Berita::create([
            'judul' => 'Tips Memulai Karir Web Developer di 2025',
            'slug' => 'tips-memulai-karir-web-developer-2025',
            'gambar_path' => 'images/berita/beritaweb.png', // Ganti dengan path gambar Anda
            'ringkasan' => 'Dunia web developing terus berkembang. Pelajari langkah-langkah penting...',
            'isi' => 'Ini adalah isi lengkap berita tentang Web Developer. Paragraf 1. \n\nIni adalah paragraf 2.',
            'penulis' => 'Admin AfterSchola',
        ]);

        Berita::create([
            'judul' => 'Mengapa UI/UX Penting untuk Bisnis Anda?',
            'slug' => 'mengapa-ui-ux-penting',
            'gambar_path' => 'images/berita/beritauiux.png', // Ganti dengan path gambar Anda
            'ringkasan' => 'UI/UX bukan hanya soal tampilan, tapi soal pengalaman pengguna...',
            'isi' => 'Ini adalah isi lengkap berita tentang UI/UX. Paragraf 1. \n\nIni adalah paragraf 2.',
            'penulis' => 'Jane Doe',
        ]);
        Berita::create([
            'judul' => 'Mengapa AI Sangat Penting untuk Bisnis Anda?',
            'slug' => 'mengapa-ai-penting',
            'gambar_path' => 'images/berita/beritaai.png', // Ganti dengan path gambar Anda
            'ringkasan' => 'UI/UX bukan hanya soal tampilan, tapi soal pengalaman pengguna...',
            'isi' => 'Ini adalah isi lengkap berita tentang UI/UX. Paragraf 1. \n\nIni adalah paragraf 2.',
            'penulis' => 'Jane Doe',
        ]);
    }
}