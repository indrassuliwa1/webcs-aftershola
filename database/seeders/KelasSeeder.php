<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents; // Usually not needed
use Illuminate\Database\Seeder;
use App\Models\Kelas; // <-- Import the Kelas model

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Kosongkan tabel sebelum mengisi (opsional tapi disarankan)
        Kelas::truncate();

        // 2. Tambahkan data kelas
        Kelas::create([
            'nama_kelas'        => 'Full-Stack Web Developer',
            'slug'              => 'full-stack-web-developer', // URL friendly name
            'deskripsi_singkat' => 'Belajar lengkap dari Front-End (React) hingga Back-End (Laravel) untuk jadi developer handal.',
            'deskripsi_lengkap' => "Pelajari A-Z pembuatan website modern. Mulai dari tampilan (HTML, CSS, JavaScript, React) hingga logika server (PHP, Laravel, Database MySQL). Cocok untuk pemula yang ingin berkarir sebagai Web Developer.", // Detail lebih panjang
            'harga'             => 1500000,
            'gambar_path'       => 'images/kelas/full.png', // Path relatif dari public
            'durasi'            => '3 Bulan Intensif',
            'materi'            => "HTML & CSS Dasar\nJavaScript Fundamental\nReact JS\nPHP Dasar\nLaravel Framework\nDatabase MySQL\nDeployment", // Pisahkan dengan newline
        ]);

        Kelas::create([
            'nama_kelas'        => 'Digital Marketing',
            'slug'              => 'digital-marketing',
            'deskripsi_singkat' => 'Kuasai SEO, SEM, dan Social Media Ads untuk meningkatkan performa bisnis Anda.',
            'deskripsi_lengkap' => "Tingkatkan penjualan dan brand awareness bisnis Anda di dunia digital. Pelajari strategi Search Engine Optimization (SEO), Search Engine Marketing (SEM) dengan Google Ads, dan iklan efektif di media sosial (Facebook, Instagram Ads).",
            'harga'             => 850000,
            'gambar_path'       => 'images/kelas/digital.png',
            'durasi'            => '2 Bulan',
            'materi'            => "Riset Keyword\nSEO On-Page & Off-Page\nGoogle Ads (Search & Display)\nFacebook & Instagram Ads\nContent Marketing\nEmail Marketing",
        ]);

        Kelas::create([
            'nama_kelas'        => 'UI/UX Design',
            'slug'              => 'ui-ux-design',
            'deskripsi_singkat' => 'Desain aplikasi yang cantik dan fungsional menggunakan Figma.',
            'deskripsi_lengkap' => "Belajar merancang tampilan antarmuka (UI) yang menarik dan pengalaman pengguna (UX) yang intuitif. Kuasai dasar-dasar desain, riset pengguna, wireframing, prototyping, hingga handoff ke developer menggunakan Figma.",
            'harga'             => 700000,
            'gambar_path'       => 'images/kelas/uiux.png',
            'durasi'            => '1.5 Bulan',
            'materi'            => "Prinsip Desain UI/UX\nUser Research\nUser Persona & Journey Mapping\nWireframing & Prototyping\nFigma Fundamental\nDesign System Basic\nUsability Testing",
        ]);

        // Tambahkan data kelas lainnya di sini jika perlu

        Kelas::create([
            'nama_kelas'        => 'Data Science',
            'slug'              => 'data-science',
            'deskripsi_singkat' => 'Analisis data dan buat prediksi akurat menggunakan Python.',
            'deskripsi_lengkap' => '...',
            'harga'             => 1200000,
            'gambar_path'       => 'images/kelas/datasience.png',
            'durasi'            => '3 Bulan',
            'materi'            => '...',
        ]);

         Kelas::create([
            'nama_kelas'        => 'Robotics',
            'slug'              => 'robotic-ai',
            'deskripsi_singkat' => 'Analisis data dan buat prediksi akurat menggunakan Python.',
            'deskripsi_lengkap' => '...',
            'harga'             => 1200000,
            'gambar_path'       => 'images/kelas/robotic.png',
            'durasi'            => '3 Bulan',
            'materi'            => '...',
        ]);

         Kelas::create([
            'nama_kelas'        => 'Game Development',
            'slug'              => 'game-development',
            'deskripsi_singkat' => 'Analisis data dan buat prediksi akurat menggunakan Python.',
            'deskripsi_lengkap' => '...',
            'harga'             => 1200000,
            'gambar_path'       => 'images/kelas/AI.png',
            'durasi'            => '3 Bulan',
            'materi'            => '...',
        ]);
    }
}