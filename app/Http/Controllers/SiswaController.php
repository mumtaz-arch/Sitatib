<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiswaRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelasList = Kelas::orderBy('nama')->get();

        return view('siswa.index', compact('kelasList'));
    }

    /**
     * Get data for DataTables.
     */
    public function data(Request $request)
    {
        $siswa = Siswa::with('kelas')->select('siswa.*');

        // Apply filters
        if ($request->filled('kelas_id')) {
            $siswa->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('jenis_kelamin')) {
            $siswa->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('poin_filter')) {
            $filter = $request->poin_filter;
            if ($filter === '0-20') {
                $siswa->whereBetween('total_poin', [0, 20]);
            } elseif ($filter === '21-50') {
                $siswa->whereBetween('total_poin', [21, 50]);
            } elseif ($filter === '51+') {
                $siswa->where('total_poin', '>', 50);
            }
        }

        return DataTables::of($siswa)
            ->addIndexColumn()
            ->addColumn('kelas_nama', function ($row) {
                return $row->kelas->nama;
            })
            ->addColumn('jenis_kelamin_label', function ($row) {
                return $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
            })
            ->addColumn('action', function ($row) {
                return view('siswa.partials.action', compact('row'))->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Export siswa to PDF.
     */
    public function exportPdf(Request $request)
    {
        $siswa = Siswa::with('kelas')->orderBy('nama')->get();

        $pdf = Pdf::loadView('siswa.pdf', compact('siswa'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('laporan-siswa-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelasList = Kelas::orderBy('nama')->get();

        return view('siswa.create', compact('kelasList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SiswaRequest $request)
    {
        Siswa::create($request->validated());

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        $siswa->load(['kelas', 'pelanggaran.jenisPelanggaran', 'pelanggaran.user']);

        return view('siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        $kelasList = Kelas::orderBy('nama')->get();

        return view('siswa.edit', compact('siswa', 'kelasList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SiswaRequest $request, Siswa $siswa)
    {
        $siswa->update($request->validated());

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        // Check if siswa has pelanggaran records
        if ($siswa->pelanggaran()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak dapat dihapus karena memiliki data pelanggaran. Hapus data pelanggaran terlebih dahulu.',
            ], 422);
        }

        $siswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Siswa berhasil dihapus.',
        ]);
    }
}
