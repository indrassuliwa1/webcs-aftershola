<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;
    protected $table = 'kelas'; // Explicitly define table name if needed
    protected $fillable = [
        'nama_kelas', 'slug', 'deskripsi_singkat', 'deskripsi_lengkap',
        'harga', 'gambar_path', 'durasi', 'materi',
    ];
}