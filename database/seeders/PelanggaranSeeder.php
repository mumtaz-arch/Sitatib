<?php

namespace Database\Seeders;

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PelanggaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswaList = Siswa::all();
        $jenisList = JenisPelanggaran::all();
        $users = User::whereHas('role', function ($q) {
            $q->whereIn('name', ['admin', 'guru']);
        })->get();

        $keterangan = [
            'Kejadian di pagi hari',
            'Dilaporkan oleh wali kelas',
            'Tertangkap saat razia',
            'Laporan dari siswa lain',
            'Diketahui saat jam istirahat',
            null,
        ];

        // Generate 50 violations across the last 6 months
        for ($i = 0; $i < 50; $i++) {
            $siswa = $siswaList->random();
            $jenis = $jenisList->random();
            $user = $users->random();
            $tanggal = Carbon::now()->subDays(rand(0, 180));

            Pelanggaran::create([
                'siswa_id' => $siswa->id,
                'jenis_pelanggaran_id' => $jenis->id,
                'user_id' => $user->id,
                'tanggal' => $tanggal,
                'keterangan' => $keterangan[array_rand($keterangan)],
                'poin' => $jenis->poin,
            ]);

            // Update siswa total_poin
            $siswa->increment('total_poin', $jenis->poin);
        }
    }
}
