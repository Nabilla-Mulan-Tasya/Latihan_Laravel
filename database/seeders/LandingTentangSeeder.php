<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingTentang;

class LandingTentangSeeder extends Seeder
{
    public function run(): void
    {
        LandingTentang::insert([
            [
                'key' => 'tentang_judul',
                'value' => 'Tentang LP3I',
            ],
            [
                'key' => 'tentang_deskripsi',
                'value' => "LP3I adalah lembaga pendidikan vokasi yang telah berdiri lebih dari 30 tahun, berfokus pada pendidikan yang langsung terhubung dengan dunia kerja.
                \n\nDengan kurikulum berbasis industri, dosen praktisi, dan jaringan perusahaan luas, LP3I telah membantu ribuan lulusan untuk siap bekerja sejak semester awal.",
            ],
            [
                'key' => 'tentang_gambar',
                'value' => 'tentang-lp3i.jpeg',
            ]
        ]);
    }
}
