<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ClassController;
use App\Models\Trainer;   
use App\Models\Prestasi; 

// Halaman utama
Route::get('/', function () {
    // Ambil semua data trainer dari DB
    $trainers = Trainer::all();
    
    // Ambil semua data prestasi dari DB
    $prestasis = Prestasi::all();

    // Kirim data ke view 'welcome'
    return view('welcome', [
        'trainers' => $trainers,
        'prestasis' => $prestasis
    ]);
});
// --- RUTE BARU UNTUK FORM KONTAK ---//
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

Route::get('/', [ClassController::class, 'index'])->name('home'); 
Route::get('/kelas/{slug}', [ClassController::class, 'show'])->name('kelas.show');
Route::get('/berita/{slug}', [ClassController::class, 'showBerita'])->name('berita.show');
// Chatbot (tetap seperti semula)
Route::post('/chatbot', function (Request $request) {
    $message = strtolower($request->input('message'));

    $responses = [
        'halo' => 'Halo juga! Ada yang bisa saya bantu? 😊',
        'daftar' => 'Untuk daftar, klik tombol “Daftar Sekarang” di halaman utama ya!',
        'kelas' => 'Kami punya berbagai kelas: Full-Stack, UI/UX, dan Data Science!',
        'harga' => 'Harga kelas mulai dari Rp700.000 hingga Rp1.500.000 💰',
        'terima kasih' => 'Sama-sama! Senang bisa membantu 😄'
    ];

    $reply = 'Maaf, saya belum mengerti pertanyaan kamu. Coba ketik: halo, daftar, kelas, atau harga.';

    foreach ($responses as $key => $response) {
        if (str_contains($message, $key)) {
            $reply = $response;
            break;
        }
    }

    return response()->json(['reply' => $reply]);
});

// 🔹 STEP 1 – Formulir pendaftaran
Route::get('/register', [PendaftaranController::class, 'showStepOne'])
     ->name('register.step1.show');

Route::post('/register/step1', [PendaftaranController::class, 'storeStepOne'])
     ->name('register.step1.store');

// 🔹 STEP 2 – Konfirmasi Pembayaran
Route::get('/konfirmasi-pembayaran', [PendaftaranController::class, 'showStepTwo'])
     ->name('register.step2.show');

Route::post('/register/step2', [PendaftaranController::class, 'storeStepTwo'])
     ->name('register.step2.store');

// 🔹 STEP 3 – Halaman Sukses
Route::get('/pendaftaran-sukses', [PendaftaranController::class, 'showSuccess'])
     ->name('register.success');
    
