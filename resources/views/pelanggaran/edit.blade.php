@extends('layouts.app')

@section('title', 'Edit Pelanggaran')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('pelanggaran.index') }}">Pelanggaran</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="page-header">
    <h1>Edit Pelanggaran</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pelanggaran.update', $pelanggaran) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                            <select class="form-select @error('siswa_id') is-invalid @enderror" id="siswa_id" name="siswa_id" required>
                                <option value="">Pilih Siswa</option>
                                @foreach($siswaList as $siswa)
                                    <option value="{{ $siswa->id }}" {{ old('siswa_id', $pelanggaran->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                        {{ $siswa->nis }} - {{ $siswa->nama }} ({{ $siswa->kelas->nama }})
                                    </option>
                                @endforeach
                            </select>
                            @error('siswa_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $pelanggaran->tanggal->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis_pelanggaran_id" class="form-label">Jenis Pelanggaran <span class="text-danger">*</span></label>
                        <select class="form-select @error('jenis_pelanggaran_id') is-invalid @enderror" id="jenis_pelanggaran_id" name="jenis_pelanggaran_id" required>
                            <option value="">Pilih Jenis Pelanggaran</option>
                            @php $lastKategori = ''; @endphp
                            @foreach($jenisPelanggaranList as $jp)
                                @if($jp->kategori !== $lastKategori)
                                    @if($lastKategori !== '') </optgroup> @endif
                                    <optgroup label="{{ ucfirst($jp->kategori) }}">
                                    @php $lastKategori = $jp->kategori; @endphp
                                @endif
                                <option value="{{ $jp->id }}" {{ old('jenis_pelanggaran_id', $pelanggaran->jenis_pelanggaran_id) == $jp->id ? 'selected' : '' }}>
                                    {{ $jp->nama }} ({{ $jp->poin }} poin)
                                </option>
                            @endforeach
                            @if($lastKategori !== '') </optgroup> @endif
                        </select>
                        @error('jenis_pelanggaran_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $pelanggaran->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px" class="me-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Simpan
                        </button>
                        <a href="{{ route('pelanggaran.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
