<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prestasi; // Import model

class PrestasiSeeder extends Seeder
{
    public function run()
    {
        Prestasi::truncate();

        Prestasi::create([
            'judul' => 'Juara 1 Lomba Coding',
            'deskripsi' => 'AfterSchola berhasil meraih juara pertama...',
            'foto_path' => 'images/prestasi/prestasi1.png' // Pastikan file ini ada
        ]);
        Prestasi::create([
            'judul' => 'Sertifikasi Internasional',
            'deskripsi' => 'Seluruh mentor kami telah tersertifikasi...',
            'foto_path' => 'images/prestasi/prestasi2.png'
        ]);
        Prestasi::create([
            'judul' => 'Partner Resmi',
            'deskripsi' => 'Bekerja sama dengan lebih dari 50 perusahaan...',
            'foto_path' => 'images/prestasi/prestasi3.png'
        ]);
        // Tambahkan data prestasi lain jika perlu
        Prestasi::create([
            'judul' => 'Partner Resmi',
            'deskripsi' => 'Bekerja sama dengan lebih dari 50 perusahaan...',
            'foto_path' => 'images/prestasi/prestasi4.png'
        ]);
    }
}