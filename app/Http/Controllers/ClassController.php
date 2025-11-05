<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Trainer;
use App\Models\Prestasi;
use App\Models\Berita; // <-- Ini sudah benar

class ClassController extends Controller
{
    /**
     * Display the homepage with classes, trainers, and prestasi.
     */
    public function index()
    {
        $kelasList = Kelas::all();
        $trainers = Trainer::all();
        $prestasis = Prestasi::all();
        
        // ===========================================
        // == BAGIAN YANG HILANG (SAYA TAMBAHKAN) ==
        // ===========================================
        
        // 1. Ambil data berita (3 terbaru)
        $beritas = Berita::latest()->take(3)->get(); 

        // 2. Kirim SEMUA data ke view 'welcome'
        return view('welcome', [
            'kelasList' => $kelasList,
            'trainers' => $trainers,
            'prestasis' => $prestasis,
            'beritas' => $beritas // <-- Tambahkan ini
        ]);
        // ===========================================
        // == AKHIR PERBAIKAN ==
        // ===========================================
    }

    /**
     * Display the detail page for a specific class.
     */
    public function show(string $slug) 
    {
        // Mencari kelas berdasarkan slug
        $kelas = Kelas::where('slug', $slug)->firstOrFail(); 

        // Mengirim data kelas ke view 'class-detail'
        return view('class-detail', ['kelas' => $kelas]);
    }

    /**
     * Display the detail page for a specific news item.
     */
    public function showBerita(string $slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        // 
        // === PERBAIKAN: Menghapus typo 'S' ===
        // 
        return view('berita-detail', ['berita' => $berita]);
    }
}

