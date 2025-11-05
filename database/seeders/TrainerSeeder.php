<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trainer; // Import model

class TrainerSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama (jika ada)
        Trainer::truncate();

        Trainer::create([
            'nama' => 'Nama Trainer 1',
            'spesialisasi' => 'Spesialisasi Trainer',
            'foto_path' => 'images/trainers/trainer.png' // Pastikan file ini ada
        ]);
        Trainer::create([
            'nama' => 'Nama Trainer 2',
            'spesialisasi' => 'Spesialisasi Trainer',
            'foto_path' => 'images/trainers/robotic.png'
        ]);
        Trainer::create([
            'nama' => 'Nama Trainer 23',
            'spesialisasi' => 'Spesialisasi Trainer',
            'foto_path' => 'images/trainers/trainer.png'
        ]);
        // Tambahkan data trainer lain jika perlu
        Trainer::create([
            'nama' => 'Nama Trainer 4',
            'spesialisasi' => 'Spesialisasi Trainer',
            'foto_path' => 'images/trainers/robotic.png'
        ]);
    }
}