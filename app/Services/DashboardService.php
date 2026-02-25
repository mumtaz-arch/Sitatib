<?php

namespace App\Services;

use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Get dashboard statistics.
     */
    public function getStats(): array
    {
        return [
            'total_siswa' => Siswa::count(),
            'total_pelanggaran' => Pelanggaran::count(),
            'total_pelanggaran_bulan_ini' => Pelanggaran::whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)
                ->count(),
            'total_poin_bulan_ini' => Pelanggaran::whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)
                ->sum('poin'),
        ];
    }

    /**
     * Get top 5 siswa with highest poin.
     */
    public function getTopSiswa(int $limit = 5): Collection
    {
        return Siswa::with('kelas')
            ->where('total_poin', '>', 0)
            ->orderByDesc('total_poin')
            ->limit($limit)
            ->get();
    }

    /**
     * Get monthly pelanggaran data for chart.
     */
    public function getMonthlyChart(int $year = null): array
    {
        $year = $year ?? Carbon::now()->year;

        $data = Pelanggaran::selectRaw('MONTH(tanggal) as month, COUNT(*) as total, SUM(poin) as poin')
            ->whereYear('tanggal', $year)
            ->groupByRaw('MONTH(tanggal)')
            ->orderByRaw('MONTH(tanggal)')
            ->get()
            ->keyBy('month');

        $months = [];
        $totals = [];
        $poins = [];

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = $monthNames[$i];
            $totals[] = $data->get($i)?->total ?? 0;
            $poins[] = $data->get($i)?->poin ?? 0;
        }

        return [
            'labels' => $months,
            'totals' => $totals,
            'poins' => $poins,
        ];
    }

    /**
     * Get calendar events for FullCalendar.
     */
    public function getCalendarEvents(): Collection
    {
        return Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran'])
            ->whereHas('siswa') // Only get pelanggaran with valid siswa
            ->orderByDesc('tanggal')
            ->limit(100)
            ->get()
            ->map(function ($pelanggaran) {
                // Handle custom pelanggaran
                $pelanggaranNama = $pelanggaran->jenisPelanggaran?->nama ?? $pelanggaran->custom_pelanggaran ?? 'Lainnya';
                $kategori = $pelanggaran->jenisPelanggaran?->kategori ?? 'lainnya';
                
                $color = match ($kategori) {
                    'ringan' => '#ffc107',
                    'sedang' => '#fd7e14',
                    'berat' => '#dc3545',
                    default => '#6c757d',
                };

                return [
                    'id' => $pelanggaran->id,
                    'title' => ($pelanggaran->siswa?->nama ?? 'Unknown') . ' - ' . $pelanggaranNama,
                    'start' => $pelanggaran->tanggal->format('Y-m-d'),
                    'color' => $color,
                    'extendedProps' => [
                        'siswa' => $pelanggaran->siswa?->nama ?? '-',
                        'kelas' => $pelanggaran->siswa?->kelas?->nama ?? '-',
                        'pelanggaran' => $pelanggaranNama,
                        'poin' => $pelanggaran->poin,
                        'kategori' => ucfirst($kategori),
                    ],
                ];
            });
    }
}
