<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;     // <-- TAMBAHKAN INI
use Illuminate\Support\Facades\Mail;       // <-- TAMBAHKAN INI
use App\Mail\PendaftaranDiterima;        // <-- TAMBAHKAN INI
use Illuminate\Support\Facades\Log;        // <-- TAMBAHKAN INI

class PendaftaranController extends Controller
{
    /**
     * Fungsi helper untuk membersihkan format Rupiah (menghapus titik).
     */
    private function cleanRupiah($string)
    {
        if (!$string) return null; // Handle input kosong
        return preg_replace('/[^0-9]/', '', $string);
    }

    /**
     * STEP 1: Menampilkan halaman formulir pendaftaran
     */
    public function showStepOne(Request $request)
    {
        return view('register');
    }

    /**
     * STEP 1: Menyimpan data pendaftaran ke database
     * lalu mengarahkan ke halaman konfirmasi pembayaran.
     */
    public function storeStepOne(Request $request)
    {
        // <-- TAMBAHKAN INI: Bersihkan input Rupiah sebelum validasi -->
        $request->merge([
            'harga' => $this->cleanRupiah($request->input('harga')),
            'jumlah_bayar' => $this->cleanRupiah($request->input('jumlah_bayar')),
        ]);
        // <-- AKHIR TAMBAHAN -->

        // ✅ Validasi field sesuai form (snake_case)
        $validatedData = $request->validate([
            'nama_wali'      => 'required|string|max:255',
            'jumlah_peserta' => 'required|integer|min:1',
            'nama_kelas'     => 'required|string|max:255',
            'harga'          => 'nullable|numeric',
            'alamat'         => 'nullable|string',
            'jumlah_bayar'   => 'nullable|numeric',
            'email'          => 'required|email',
            'whatsapp'       => 'required|string',
        ]);

        // Tambahkan status awal
        $validatedData['status'] = 'pending';

        // Simpan ke database
        $pendaftaran = Pendaftaran::create($validatedData);

        // Simpan ID pendaftaran ke session
        $request->session()->put('pendaftaran_id', $pendaftaran->id);

        // <-- TAMBAHKAN INI: Kirim email konfirmasi -->
        try {
            // Kirim email ke alamat yang diisi di form
            Mail::to($pendaftaran->email)->send(new PendaftaranDiterima($pendaftaran));
        } catch (\Exception $e) {
            // Jika email gagal, jangan gagalkan registrasi.
            // Cukup log error-nya untuk diperiksa admin nanti.
            Log::error('Gagal mengirim email pendaftaran: ' . $e->getMessage());
        }
        // <-- AKHIR TAMBAHAN -->

        // Redirect ke halaman konfirmasi pembayaran
        return redirect()->route('register.step2.show');
    }

    /**
     * STEP 2: Menampilkan halaman konfirmasi pembayaran
     */
    public function showStepTwo(Request $request)
    {
        $pendaftaranId = $request->session()->get('pendaftaran_id');

        if (!$pendaftaranId) {
            return redirect()->route('register.step1.show');
        }

        $data = Pendaftaran::find($pendaftaranId);

        if (!$data) {
            $request->session()->forget('pendaftaran_id');
            return redirect()->route('register.step1.show');
        }

        return view('payment-confirmation', ['data' => $data]);
    }

    /**
     * STEP 2: Menyimpan konfirmasi pembayaran (upload bukti)
     */
    public function storeStepTwo(Request $request)
    {
        // <-- TAMBAHKAN INI: Bersihkan input Rupiah sebelum validasi -->
        $request->merge([
            'jumlah_bayar_konfirmasi' => $this->cleanRupiah($request->input('jumlah_bayar_konfirmasi')),
        ]);
        // <-- AKHIR TAMBAHAN -->

        $validatedData = $request->validate([
            'jumlah_bayar_konfirmasi' => 'required|numeric',
            'bukti_pembayaran' => 'required|file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pendaftaranId = $request->session()->get('pendaftaran_id');
        $pendaftaran = Pendaftaran::find($pendaftaranId);

        if (!$pendaftaran) {
            return redirect()->route('register.step1.show');
        }

        // Upload bukti pembayaran
        $path = $request->file('bukti_pembayaran')->store('public/bukti_pembayaran');
        $urlPath = Storage::url($path);

        // Update data pendaftaran
        $pendaftaran->update([
            'jumlah_bayar' => $validatedData['jumlah_bayar_konfirmasi'],
            'bukti_pembayaran' => $urlPath,
            'status' => 'completed',
        ]);

        // Hapus session
        $request->session()->forget('pendaftaran_id');

        // Redirect ke halaman sukses
        return redirect()->route('register.success');
    }

    /**
     * STEP 3: Halaman sukses
     */
    public function showSuccess()
    {
        return view('register-success');
    }
}

