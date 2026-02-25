<?php

namespace App\Services;

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class PelanggaranService
{
    /**
     * Create a new pelanggaran and update siswa total_poin.
     */
    public function create(array $data): Pelanggaran
    {
        return DB::transaction(function () use ($data) {
            // Check if it's a custom pelanggaran
            if (($data['jenis_pelanggaran_id'] ?? '') === 'lainnya') {
                // Use custom poin from input
                $poin = $data['custom_poin'] ?? 0;
                $jenisPelanggaranId = null;
                $customPelanggaran = $data['custom_pelanggaran'] ?? null;
            } else {
                $jenisPelanggaran = JenisPelanggaran::findOrFail($data['jenis_pelanggaran_id']);
                $poin = $jenisPelanggaran->poin;
                $jenisPelanggaranId = $data['jenis_pelanggaran_id'];
                $customPelanggaran = null;
            }

            $pelanggaran = Pelanggaran::create([
                'siswa_id' => $data['siswa_id'],
                'jenis_pelanggaran_id' => $jenisPelanggaranId,
                'user_id' => $data['user_id'],
                'tanggal' => $data['tanggal'],
                'keterangan' => $data['keterangan'] ?? null,
                'poin' => $poin,
                'custom_pelanggaran' => $customPelanggaran,
            ]);

            $this->updateSiswaTotalPoin($data['siswa_id']);

            return $pelanggaran;
        });
    }

    /**
     * Update an existing pelanggaran.
     */
    public function update(Pelanggaran $pelanggaran, array $data): Pelanggaran
    {
        return DB::transaction(function () use ($pelanggaran, $data) {
            $oldSiswaId = $pelanggaran->siswa_id;

            // Check if it's a custom pelanggaran
            if ($data['jenis_pelanggaran_id'] === 'lainnya') {
                $poin = $data['custom_poin'];
                $jenisPelanggaranId = null;
                $customPelanggaran = $data['custom_pelanggaran'];
            } else {
                $jenisPelanggaran = JenisPelanggaran::findOrFail($data['jenis_pelanggaran_id']);
                $poin = $jenisPelanggaran->poin;
                $jenisPelanggaranId = $data['jenis_pelanggaran_id'];
                $customPelanggaran = null;
            }

            $pelanggaran->update([
                'siswa_id' => $data['siswa_id'],
                'jenis_pelanggaran_id' => $jenisPelanggaranId,
                'tanggal' => $data['tanggal'],
                'keterangan' => $data['keterangan'] ?? null,
                'poin' => $poin,
                'custom_pelanggaran' => $customPelanggaran,
            ]);

            // Update old siswa poin if changed
            if ($oldSiswaId !== $data['siswa_id']) {
                $this->updateSiswaTotalPoin($oldSiswaId);
            }

            $this->updateSiswaTotalPoin($data['siswa_id']);

            return $pelanggaran->fresh();
        });
    }

    /**
     * Soft delete a pelanggaran and update siswa total_poin.
     */
    public function delete(Pelanggaran $pelanggaran): bool
    {
        return DB::transaction(function () use ($pelanggaran) {
            $siswaId = $pelanggaran->siswa_id;
            $pelanggaran->delete();

            $this->updateSiswaTotalPoin($siswaId);

            return true;
        });
    }

    /**
     * Restore a soft deleted pelanggaran and update siswa total_poin.
     */
    public function restore(int $pelanggaranId): Pelanggaran
    {
        return DB::transaction(function () use ($pelanggaranId) {
            $pelanggaran = Pelanggaran::withTrashed()->findOrFail($pelanggaranId);
            $pelanggaran->restore();

            $this->updateSiswaTotalPoin($pelanggaran->siswa_id);

            return $pelanggaran;
        });
    }

    /**
     * Force delete a pelanggaran permanently.
     */
    public function forceDelete(int $pelanggaranId): bool
    {
        return DB::transaction(function () use ($pelanggaranId) {
            $pelanggaran = Pelanggaran::withTrashed()->findOrFail($pelanggaranId);
            $siswaId = $pelanggaran->siswa_id;
            $pelanggaran->forceDelete();

            $this->updateSiswaTotalPoin($siswaId);

            return true;
        });
    }

    /**
     * Recalculate and update siswa total_poin based on active pelanggaran.
     */
    private function updateSiswaTotalPoin(int $siswaId): void
    {
        $siswa = Siswa::findOrFail($siswaId);
        $totalPoin = Pelanggaran::where('siswa_id', $siswaId)
            ->whereNull('deleted_at')
            ->sum('poin');

        $siswa->update(['total_poin' => $totalPoin]);
    }
}
