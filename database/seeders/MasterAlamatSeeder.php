<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterAlamatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('master_alamat')->insert([
        [
        'provinsi' => 'DKI Jakarta',
        'kota' => 'Jakarta Pusat',
        'kecamatan' => 'Senayan',
        'kode_pos' => '10310',
        'created_at' => now(),
        'updated_at' => now(),
    ],
[
        'provinsi' => 'Jawa Barat',
        'kota' => 'Bandung',
        'kecamatan' => 'Ciamis',
        'kode_pos' => '40131',
        'created_at' => now(),
        'updated_at' => now(),
],
[
        'provinsi' => 'Jawa Tengah',
        'kota' => 'Semarang',
        'kecamatan' => 'Banyuwangi',
        'kode_pos' => '50263',
        'created_at' => now(),
        'updated_at' => now(),
],
[
        'provinsi' => 'Jawa Timur',
        'kota' => 'Surabaya',
        'kecamatan' => 'Tegalsari',
        'kode_pos' => '60262',
        'created_at' => now(),
        'updated_at' => now(),
],
[
        'provinsi' => 'Bali',
        'kota' => 'Denpasar',
        'kecamatan' => 'Denpasar Selatan',
        'kode_pos' => '80228',
        'created_at' => now(),
        'updated_at' => now(),
        ],
    ]);
  }
}