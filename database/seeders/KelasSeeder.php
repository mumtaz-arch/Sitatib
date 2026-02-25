<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasList = [
            ['nama' => 'X RPL 1', 'tingkat' => 'X', 'jurusan' => 'RPL'],
            ['nama' => 'X RPL 2', 'tingkat' => 'X', 'jurusan' => 'RPL'],
            ['nama' => 'X TKJ 1', 'tingkat' => 'X', 'jurusan' => 'TKJ'],
            ['nama' => 'X TKJ 2', 'tingkat' => 'X', 'jurusan' => 'TKJ'],
            ['nama' => 'XI RPL 1', 'tingkat' => 'XI', 'jurusan' => 'RPL'],
            ['nama' => 'XI RPL 2', 'tingkat' => 'XI', 'jurusan' => 'RPL'],
            ['nama' => 'XI TKJ 1', 'tingkat' => 'XI', 'jurusan' => 'TKJ'],
            ['nama' => 'XI TKJ 2', 'tingkat' => 'XI', 'jurusan' => 'TKJ'],
            ['nama' => 'XII RPL 1', 'tingkat' => 'XII', 'jurusan' => 'RPL'],
            ['nama' => 'XII RPL 2', 'tingkat' => 'XII', 'jurusan' => 'RPL'],
            ['nama' => 'XII TKJ 1', 'tingkat' => 'XII', 'jurusan' => 'TKJ'],
            ['nama' => 'XII TKJ 2', 'tingkat' => 'XII', 'jurusan' => 'TKJ'],
        ];

        foreach ($kelasList as $kelas) {
            Kelas::updateOrCreate(
                ['nama' => $kelas['nama']],
                $kelas
            );
        }
    }
}
