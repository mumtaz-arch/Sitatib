<?php

namespace Database\Seeders;

use App\Models\JenisPelanggaran;
use Illuminate\Database\Seeder;

class JenisPelanggaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisPelanggaran = [
            // Ringan (1-10 poin)
            ['nama' => 'Terlambat masuk sekolah', 'kategori' => 'ringan', 'poin' => 5, 'deskripsi' => 'Datang terlambat ke sekolah tanpa alasan yang jelas'],
            ['nama' => 'Tidak memakai atribut lengkap', 'kategori' => 'ringan', 'poin' => 5, 'deskripsi' => 'Tidak memakai dasi, topi, atau atribut sekolah lainnya'],
            ['nama' => 'Rambut tidak rapi (putra)', 'kategori' => 'ringan', 'poin' => 5, 'deskripsi' => 'Rambut panjang atau tidak rapi untuk siswa putra'],
            ['nama' => 'Tidak mengerjakan PR', 'kategori' => 'ringan', 'poin' => 5, 'deskripsi' => 'Tidak mengerjakan pekerjaan rumah yang ditugaskan'],
            ['nama' => 'Makan di dalam kelas', 'kategori' => 'ringan', 'poin' => 3, 'deskripsi' => 'Makan atau minum saat jam pelajaran berlangsung'],

            // Sedang (11-25 poin)
            ['nama' => 'Membolos', 'kategori' => 'sedang', 'poin' => 15, 'deskripsi' => 'Tidak masuk sekolah tanpa keterangan'],
            ['nama' => 'Keluar kelas tanpa izin', 'kategori' => 'sedang', 'poin' => 10, 'deskripsi' => 'Meninggalkan kelas saat jam pelajaran tanpa izin guru'],
            ['nama' => 'Membawa HP tanpa izin', 'kategori' => 'sedang', 'poin' => 15, 'deskripsi' => 'Membawa dan menggunakan handphone di area sekolah'],
            ['nama' => 'Berkata kasar', 'kategori' => 'sedang', 'poin' => 20, 'deskripsi' => 'Menggunakan kata-kata kasar atau tidak sopan'],
            ['nama' => 'Tidak mengikuti upacara', 'kategori' => 'sedang', 'poin' => 10, 'deskripsi' => 'Tidak mengikuti upacara bendera tanpa alasan yang jelas'],

            // Berat (26-50 poin)
            ['nama' => 'Berkelahi', 'kategori' => 'berat', 'poin' => 40, 'deskripsi' => 'Terlibat perkelahian dengan sesama siswa'],
            ['nama' => 'Merokok di lingkungan sekolah', 'kategori' => 'berat', 'poin' => 50, 'deskripsi' => 'Kedapatan merokok di area sekolah'],
            ['nama' => 'Bullying', 'kategori' => 'berat', 'poin' => 45, 'deskripsi' => 'Melakukan perundungan terhadap siswa lain'],
            ['nama' => 'Merusak fasilitas sekolah', 'kategori' => 'berat', 'poin' => 35, 'deskripsi' => 'Dengan sengaja merusak properti atau fasilitas sekolah'],
            ['nama' => 'Mencuri', 'kategori' => 'berat', 'poin' => 50, 'deskripsi' => 'Mengambil barang milik orang lain tanpa izin'],
        ];

        foreach ($jenisPelanggaran as $jenis) {
            JenisPelanggaran::updateOrCreate(
                ['nama' => $jenis['nama']],
                $jenis
            );
        }
    }
}
