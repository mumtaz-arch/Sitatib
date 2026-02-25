<?php

namespace App\Http\Controllers;

use App\Http\Requests\PelanggaranRequest;
use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Services\PelanggaranService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PelanggaranController extends Controller
{
    public function __construct(
        private PelanggaranService $pelanggaranService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelasList = Kelas::orderBy('nama')->get();
        $jenisPelanggaranList = JenisPelanggaran::orderBy('nama')->get();

        return view('pelanggaran.index', compact('kelasList', 'jenisPelanggaranList'));
    }

    /**
     * Get data for DataTables.
     */
    public function data(Request $request)
    {
        $pelanggaran = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'user'])
            ->select('pelanggaran.*');

        if ($request->has('trashed') && $request->trashed === 'true') {
            $pelanggaran = Pelanggaran::onlyTrashed()
                ->with(['siswa.kelas', 'jenisPelanggaran', 'user'])
                ->select('pelanggaran.*');
        }

        // Apply filters
        if ($request->filled('kelas_id')) {
            $pelanggaran->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('kategori')) {
            $pelanggaran->whereHas('jenisPelanggaran', function ($q) use ($request) {
                $q->where('kategori', $request->kategori);
            });
        }

        if ($request->filled('tanggal_dari')) {
            $pelanggaran->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $pelanggaran->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        return DataTables::of($pelanggaran)
            ->addIndexColumn()
            ->addColumn('siswa_nama', function ($row) {
                return $row->siswa?->nama ?? '-';
            })
            ->addColumn('kelas_nama', function ($row) {
                return $row->siswa?->kelas?->nama ?? '-';
            })
            ->addColumn('jenis_pelanggaran_nama', function ($row) {
                return $row->jenisPelanggaran?->nama ?? $row->custom_pelanggaran ?? 'Lainnya';
            })
            ->addColumn('kategori_badge', function ($row) {
                $kategori = $row->jenisPelanggaran?->kategori ?? 'lainnya';
                $color = match ($kategori) {
                    'ringan' => 'warning',
                    'sedang' => 'orange',
                    'berat' => 'danger',
                    default => 'secondary',
                };
                return '<span class="badge bg-' . $color . '">' . ucfirst($kategori) . '</span>';
            })
            ->addColumn('tanggal_formatted', function ($row) {
                return $row->tanggal->format('d/m/Y');
            })
            ->addColumn('pencatat', function ($row) {
                return $row->user?->name ?? '-';
            })
            ->addColumn('action', function ($row) use ($request) {
                $trashed = $request->has('trashed') && $request->trashed === 'true';
                return view('pelanggaran.partials.action', compact('row', 'trashed'))->render();
            })
            ->rawColumns(['kategori_badge', 'action'])
            ->make(true);
    }

    /**
     * Export pelanggaran to PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Pelanggaran::with(['siswa.kelas', 'jenisPelanggaran', 'user'])
            ->orderByDesc('tanggal');

        // Apply filters
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('jenisPelanggaran', function ($q) use ($request) {
                $q->where('kategori', $request->kategori);
            });
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $pelanggaran = $query->get();
        $filters = $request->only(['kelas_id', 'kategori', 'tanggal_dari', 'tanggal_sampai']);

        $pdf = Pdf::loadView('pelanggaran.pdf', compact('pelanggaran', 'filters'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-pelanggaran-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswaList = Siswa::with('kelas')->orderBy('nama')->get();
        $jenisPelanggaranList = JenisPelanggaran::orderBy('kategori')->orderBy('nama')->get();

        return view('pelanggaran.create', compact('siswaList', 'jenisPelanggaranList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PelanggaranRequest $request)
    {
        $this->pelanggaranService->create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Pelanggaran berhasil dicatat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggaran $pelanggaran)
    {
        $siswaList = Siswa::with('kelas')->orderBy('nama')->get();
        $jenisPelanggaranList = JenisPelanggaran::orderBy('kategori')->orderBy('nama')->get();

        return view('pelanggaran.edit', compact('pelanggaran', 'siswaList', 'jenisPelanggaranList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PelanggaranRequest $request, Pelanggaran $pelanggaran)
    {
        $this->pelanggaranService->update($pelanggaran, $request->validated());

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Pelanggaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Pelanggaran $pelanggaran)
    {
        $this->pelanggaranService->delete($pelanggaran);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggaran berhasil dihapus.',
        ]);
    }

    /**
     * Display trashed pelanggaran.
     */
    public function trash()
    {
        return view('pelanggaran.trash');
    }

    /**
     * Restore a soft deleted pelanggaran.
     */
    public function restore(int $id)
    {
        $this->pelanggaranService->restore($id);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggaran berhasil dipulihkan.',
        ]);
    }

    /**
     * Force delete a pelanggaran permanently.
     */
    public function forceDelete(int $id)
    {
        $this->pelanggaranService->forceDelete($id);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggaran berhasil dihapus permanen.',
        ]);
    }

    /**
     * Get detail of a pelanggaran for modal.
     */
    public function detail(Pelanggaran $pelanggaran)
    {
        $pelanggaran->load(['siswa.kelas', 'jenisPelanggaran', 'user']);
        
        return view('pelanggaran.partials.detail', compact('pelanggaran'));
    }
}
