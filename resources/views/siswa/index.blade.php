@extends('layouts.app')

@section('title', 'Siswa')

@section('breadcrumb')
<li class="breadcrumb-item active">Siswa</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1>Data Siswa</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('siswa.export-pdf') }}" class="btn btn-danger" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px" class="me-1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
            Export PDF
        </a>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px" class="me-1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Siswa
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Filter Kelas</label>
                <select id="filterKelas" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenis Kelamin</label>
                <select id="filterJenisKelamin" class="form-select">
                    <option value="">Semua</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Total Poin</label>
                <select id="filterPoin" class="form-select">
                    <option value="">Semua</option>
                    <option value="0-20">0-20 (Baik)</option>
                    <option value="21-50">21-50 (Perlu Perhatian)</option>
                    <option value="51+">51+ (Kritis)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="button" class="btn btn-secondary w-100" onclick="resetFilters()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Reset Filter
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table id="siswaTable" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Total Poin</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
let table;

function reloadTable() {
    table.ajax.reload();
}

function resetFilters() {
    $('#filterKelas').val('');
    $('#filterJenisKelamin').val('');
    $('#filterPoin').val('');
    table.ajax.reload();
}

$(document).ready(function() {
    table = $('#siswaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("siswa.data") }}',
            data: function(d) {
                d.kelas_id = $('#filterKelas').val();
                d.jenis_kelamin = $('#filterJenisKelamin').val();
                d.poin_filter = $('#filterPoin').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'nis', name: 'nis' },
            { data: 'nama', name: 'nama' },
            { data: 'kelas_nama', name: 'kelas.nama' },
            { data: 'jenis_kelamin_label', name: 'jenis_kelamin' },
            { data: 'total_poin', name: 'total_poin', render: function(data) {
                let badge = data > 50 ? 'danger' : (data > 20 ? 'warning' : 'success');
                return '<span class="badge bg-' + badge + '">' + data + '</span>';
            }},
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[2, 'asc']], // Sort by nama ascending
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });

    // Filter change events
    $('#filterKelas, #filterJenisKelamin, #filterPoin').on('change', function() {
        table.ajax.reload();
    });
});
</script>
@endpush
