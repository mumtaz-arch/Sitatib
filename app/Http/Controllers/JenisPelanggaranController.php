<?php

namespace App\Http\Controllers;

use App\Http\Requests\JenisPelanggaranRequest;
use App\Models\JenisPelanggaran;
use Yajra\DataTables\Facades\DataTables;

class JenisPelanggaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('jenis-pelanggaran.index');
    }

    /**
     * Get data for DataTables.
     */
    public function data()
    {
        $jenisPelanggaran = JenisPelanggaran::withCount('pelanggaran');

        return DataTables::of($jenisPelanggaran)
            ->addIndexColumn()
            ->addColumn('kategori_badge', function ($row) {
                $color = match ($row->kategori) {
                    'ringan' => 'warning',
                    'sedang' => 'orange',
                    'berat' => 'danger',
                    default => 'secondary',
                };
                return '<span class="badge bg-' . $color . '">' . ucfirst($row->kategori) . '</span>';
            })
            ->addColumn('digunakan', function ($row) {
                return ($row->pelanggaran_count ?? 0) . ' kali';
            })
            ->addColumn('action', function ($row) {
                return view('jenis-pelanggaran.partials.action', compact('row'))->render();
            })
            ->rawColumns(['kategori_badge', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis-pelanggaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JenisPelanggaranRequest $request)
    {
        JenisPelanggaran::create($request->validated());

        return redirect()->route('jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JenisPelanggaran $jenisPelanggaran)
    {
        return view('jenis-pelanggaran.edit', compact('jenisPelanggaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JenisPelanggaranRequest $request, JenisPelanggaran $jenisPelanggaran)
    {
        $jenisPelanggaran->update($request->validated());

        return redirect()->route('jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JenisPelanggaran $jenisPelanggaran)
    {
        if ($jenisPelanggaran->pelanggaran()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis pelanggaran tidak dapat dihapus karena masih digunakan.',
            ], 422);
        }

        $jenisPelanggaran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jenis pelanggaran berhasil dihapus.',
        ]);
    }
}
