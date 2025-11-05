<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage; // <-- Import Model

class ContactController extends Controller
{
    /**
     * Menyimpan pesan kontak baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'contactName' => 'required|string|max:255',
            'contactEmail' => 'required|email|max:255',
            'contactComment' => 'required|string|min:10',
        ]);

        // 2. Simpan ke Database
        ContactMessage::create([
            'nama' => $validatedData['contactName'],
            'email' => $validatedData['contactEmail'],
            'komentar' => $validatedData['contactComment'],
        ]);

        // 3. Kembali ke halaman sebelumnya dengan pesan sukses
      return redirect('/#kontak')->with('success', 'Pesan Anda berhasil terkirim! Terima kasih.');
    }
}