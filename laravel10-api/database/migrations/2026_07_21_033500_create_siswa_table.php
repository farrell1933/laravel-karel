<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('siswa')->insert([
            [
                'nama_siswa' => 'Ahmad Fauzi',
            ],
            [
                'nama_siswa' => 'Siti Nurhaliza',
            ],
            [
                'nama_siswa' => 'Rizky Ramadhan',
            ],
            [
                'nama_siswa' => 'Dewi Lestari',
            ],
            [
                'nama_siswa' => 'Budi Santoso',
            ],
            [
                'nama_siswa' => 'Citra Amelia',
            ],
            [
                'nama_siswa' => 'Fajar Maulana',
            ],
            [
                'nama_siswa' => 'Nabila Putri',
            ],
            [
                'nama_siswa' => 'Andika Pratama',
            ],
            [
                'nama_siswa' => 'Rani Oktaviani',
            ],
        ]);
    }
}