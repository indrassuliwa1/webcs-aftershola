<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans'; // sesuaikan dengan nama tabel kamu

    protected $fillable = [
        'nama_wali',
        'jumlah_peserta',
        'nama_kelas',
        'harga',
        'alamat',
        'jumlah_bayar',
        'email',
        'whatsapp',
        'bukti_pembayaran',
        'status',
    ];
}
