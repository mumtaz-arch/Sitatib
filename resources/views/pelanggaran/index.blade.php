@extends('layouts.app')

@section('title', 'Pelanggaran')

@section('breadcrumb')
<li class="breadcrumb-item active">Pelanggaran</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1>Data Pelanggaran</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('pelanggaran.export-pdf') }}" class="btn btn-danger" id="btnExportPdf" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px" class="me-1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
            Export PDF
        </a>
        <a href="{{ route('pelanggaran.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px" class="me-1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Catat Pelanggaran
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
            <div class="col-md-2">
                <label class="form-label">Kategori</label>
                <select id="filterKategori" class="form-select">
                    <option value="">Semua</option>
                    <option value="ringan">Ringan</option>
                    <option value="sedang">Sedang</option>
                    <option value="berat">Berat</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tanggal Dari</label>
                <input type="date" id="filterTanggalDari" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tanggal Sampai</label>
                <input type="date" id="filterTanggalSampai" class="form-control">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="button" class="btn btn-secondary flex-fill" onclick="resetFilters()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table id="pelanggaranTable" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Pelanggaran</th>
                    <th>Kategori</th>
                    <th>Poin</th>
                    <th>Pencatat</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pelanggaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let table;
let detailModal;

function reloadTable() {
    table.ajax.reload();
}

function resetFilters() {
    $('#filterKelas').val('');
    $('#filterKategori').val('');
    $('#filterTanggalDari').val('');
    $('#filterTanggalSampai').val('');
    table.ajax.reload();
    updateExportLink();
}

function updateExportLink() {
    let url = '{{ route("pelanggaran.export-pdf") }}';
    let params = [];
    
    if ($('#filterKelas').val()) params.push('kelas_id=' + $('#filterKelas').val());
    if ($('#filterKategori').val()) params.push('kategori=' + $('#filterKategori').val());
    if ($('#filterTanggalDari').val()) params.push('tanggal_dari=' + $('#filterTanggalDari').val());
    if ($('#filterTanggalSampai').val()) params.push('tanggal_sampai=' + $('#filterTanggalSampai').val());
    
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    
    $('#btnExportPdf').attr('href', url);
}

function showDetail(id) {
    detailModal.show();
    
    $.get('{{ url("pelanggaran") }}/' + id + '/detail', function(data) {
        $('#detailContent').html(data);
    }).fail(function() {
        $('#detailContent').html('<div class="alert alert-danger">Gagal memuat detail.</div>');
    });
}

$(document).ready(function() {
    detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
    
    table = $('#pelanggaranTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("pelanggaran.data") }}',
            data: function(d) {
                d.kelas_id = $('#filterKelas').val();
                d.kategori = $('#filterKategori').val();
                d.tanggal_dari = $('#filterTanggalDari').val();
                d.tanggal_sampai = $('#filterTanggalSampai').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'tanggal_formatted', name: 'tanggal' },
            { data: 'siswa_nama', name: 'siswa.nama' },
            { data: 'kelas_nama', name: 'siswa.kelas.nama' },
            { data: 'jenis_pelanggaran_nama', name: 'jenisPelanggaran.nama' },
            { data: 'kategori_badge', name: 'jenisPelanggaran.kategori' },
            { data: 'poin', name: 'poin' },
            { data: 'pencatat', name: 'user.name' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[1, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });

    // Filter change events
    $('#filterKelas, #filterKategori, #filterTanggalDari, #filterTanggalSampai').on('change', function() {
        table.ajax.reload();
        updateExportLink();
    });
});
</script>
@endpush
