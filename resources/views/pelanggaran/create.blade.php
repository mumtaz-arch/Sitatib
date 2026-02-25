@extends('layouts.app')

@section('title', 'Catat Pelanggaran')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('pelanggaran.index') }}">Pelanggaran</a></li>
<li class="breadcrumb-item active">Catat</li>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
    }
    #customPelanggaranFields {
        display: none;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Catat Pelanggaran Baru</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pelanggaran.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                            <select class="form-select @error('siswa_id') is-invalid @enderror" id="siswa_id" name="siswa_id" required>
                                <option value="">Pilih Siswa</option>
                                @foreach($siswaList as $siswa)
                                    <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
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
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis_pelanggaran_id" class="form-label">Jenis Pelanggaran <span class="text-danger">*</span></label>
                        <select class="form-select @error('jenis_pelanggaran_id') is-invalid @enderror" id="jenis_pelanggaran_id" name="jenis_pelanggaran_id">
                            <option value="">Pilih Jenis Pelanggaran</option>
                            @php $lastKategori = ''; @endphp
                            @foreach($jenisPelanggaranList as $jp)
                                @if($jp->kategori !== $lastKategori)
                                    @if($lastKategori !== '') </optgroup> @endif
                                    <optgroup label="{{ ucfirst($jp->kategori) }}">
                                    @php $lastKategori = $jp->kategori; @endphp
                                @endif
                                <option value="{{ $jp->id }}" data-poin="{{ $jp->poin }}" {{ old('jenis_pelanggaran_id') == $jp->id ? 'selected' : '' }}>
                                    {{ $jp->nama }} ({{ $jp->poin }} poin)
                                </option>
                            @endforeach
                            @if($lastKategori !== '') </optgroup> @endif
                            <optgroup label="Lainnya">
                                <option value="lainnya" {{ old('jenis_pelanggaran_id') == 'lainnya' ? 'selected' : '' }}>Lainnya (Input Manual)</option>
                            </optgroup>
                        </select>
                        @error('jenis_pelanggaran_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Custom Pelanggaran Fields -->
                    <div id="customPelanggaranFields">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="custom_pelanggaran" class="form-label">Nama Pelanggaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('custom_pelanggaran') is-invalid @enderror" id="custom_pelanggaran" name="custom_pelanggaran" value="{{ old('custom_pelanggaran') }}" placeholder="Masukkan nama pelanggaran">
                                @error('custom_pelanggaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="custom_poin" class="form-label">Poin <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('custom_poin') is-invalid @enderror" id="custom_poin" name="custom_poin" value="{{ old('custom_poin') }}" min="1" max="100" placeholder="Poin">
                                @error('custom_poin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="alert alert-info mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px" class="me-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            Pelanggaran custom tidak akan ditambahkan ke master data Jenis Pelanggaran.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 for siswa dropdown with search
    $('#siswa_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Cari atau pilih siswa...',
        allowClear: false,
        width: '100%'
    });
    
    // Toggle custom pelanggaran fields
    $('#jenis_pelanggaran_id').on('change', function() {
        if ($(this).val() === 'lainnya') {
            $('#customPelanggaranFields').slideDown();
            $('#custom_pelanggaran').prop('required', true);
            $('#custom_poin').prop('required', true);
        } else {
            $('#customPelanggaranFields').slideUp();
            $('#custom_pelanggaran').prop('required', false).val('');
            $('#custom_poin').prop('required', false).val('');
        }
    });
    
    // Check on page load for old values
    if ($('#jenis_pelanggaran_id').val() === 'lainnya') {
        $('#customPelanggaranFields').show();
        $('#custom_pelanggaran').prop('required', true);
        $('#custom_poin').prop('required', true);
    }
});
</script>
@endpush
