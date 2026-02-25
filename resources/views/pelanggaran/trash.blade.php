@extends('layouts.app')

@section('title', 'Sampah Pelanggaran')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('pelanggaran.index') }}">Pelanggaran</a></li>
<li class="breadcrumb-item active">Sampah</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1>Sampah Pelanggaran</h1>
    <a href="{{ route('pelanggaran.index') }}" class="btn btn-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px" class="me-1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
        </svg>
        Kembali
    </a>
</div>

<div class="alert alert-info">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="me-2" style="width:20px;height:20px;display:inline">
        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
    </svg>
    Data pelanggaran yang dihapus akan tersimpan di sini. Anda dapat memulihkan atau menghapus secara permanen.
</div>

<div class="card">
    <div class="card-body">
        <table id="trashTable" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Pelanggaran</th>
                    <th>Poin</th>
                    <th>Dihapus Pada</th>
                    <th width="120">Aksi</th>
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

$(document).ready(function() {
    table = $('#trashTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("pelanggaran.data") }}?trashed=true',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'tanggal_formatted', name: 'tanggal' },
            { data: 'siswa_nama', name: 'siswa.nama' },
            { data: 'kelas_nama', name: 'siswa.kelas.nama' },
            { data: 'jenis_pelanggaran_nama', name: 'jenisPelanggaran.nama' },
            { data: 'poin', name: 'poin' },
            { data: 'deleted_at', name: 'deleted_at', render: function(data) {
                return new Date(data).toLocaleDateString('id-ID');
            }},
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });
});
</script>
@endpush
