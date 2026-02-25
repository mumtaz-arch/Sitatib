<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $namaLaki = [
            'Ahmad Rizki', 'Budi Santoso', 'Cahyo Nugroho', 'Dimas Pratama', 'Eko Prasetyo',
            'Fajar Hidayat', 'Gilang Ramadhan', 'Hendra Wijaya', 'Irfan Maulana', 'Joko Susilo',
            'Kevin Anggara', 'Lukman Hakim', 'Muhammad Iqbal', 'Naufal Azhar', 'Oscar Permana',
        ];

        $namaPerempuan = [
            'Anisa Rahma', 'Bunga Citra', 'Citra Dewi', 'Dina Maharani', 'Eka Putri',
            'Fitri Handayani', 'Gita Savitri', 'Hana Pertiwi', 'Indah Permata', 'Julia Sari',
            'Kartika Sari', 'Lestari Wulan', 'Maya Anggraini', 'Nadia Kusuma', 'Olivia Zahra',
        ];

        $kelasList = Kelas::all();
        $nisCounter = 1;

        foreach ($kelasList as $kelas) {
            // Add 3 students per class
            for ($i = 0; $i < 3; $i++) {
                $isLaki = $i % 2 === 0;
                $namaPool = $isLaki ? $namaLaki : $namaPerempuan;
                $nama = $namaPool[array_rand($namaPool)];

                $year = match ($kelas->tingkat) {
                    'X' => '2025',
                    'XI' => '2024',
                    'XII' => '2023',
                    default => '2025',
                };

                Siswa::create([
                    'nis' => $year . str_pad($nisCounter++, 4, '0', STR_PAD_LEFT),
                    'nama' => $nama,
                    'jenis_kelamin' => $isLaki ? 'L' : 'P',
                    'kelas_id' => $kelas->id,
                    'total_poin' => 0,
                ]);
            }
        }
    }
}
