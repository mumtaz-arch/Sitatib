@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('siswa.index') }}">Siswa</a></li>
<li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1>Detail Siswa</h1>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Informasi Siswa</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="120">NIS</th>
                        <td>{{ $siswa->nis }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $siswa->nama }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $siswa->kelas->nama }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    <tr>
                        <th>Total Poin</th>
                        <td>
                            @php
                                $badgeClass = $siswa->total_poin > 50 ? 'danger' : ($siswa->total_poin > 20 ? 'warning' : 'success');
                            @endphp
                            <span class="badge bg-{{ $badgeClass }} fs-6">{{ $siswa->total_poin }} poin</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Riwayat Pelanggaran</div>
            <div class="card-body">
                @if($siswa->pelanggaran->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelanggaran</th>
                                <th>Kategori</th>
                                <th>Poin</th>
                                <th>Pencatat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswa->pelanggaran->sortByDesc('tanggal') as $index => $pelanggaran)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $pelanggaran->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $pelanggaran->jenisPelanggaran->nama }}</td>
                                <td>
                                    @php
                                        $catColor = match($pelanggaran->jenisPelanggaran->kategori) {
                                            'ringan' => 'warning',
                                            'sedang' => 'orange',
                                            'berat' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $catColor }}">{{ ucfirst($pelanggaran->jenisPelanggaran->kategori) }}</span>
                                </td>
                                <td>{{ $pelanggaran->poin }}</td>
                                <td>{{ $pelanggaran->user->name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center text-muted py-4">
                    Belum ada riwayat pelanggaran
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
