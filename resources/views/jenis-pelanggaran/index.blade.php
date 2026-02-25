@extends('layouts.app')

@section('title', 'Jenis Pelanggaran')

@section('breadcrumb')
<li class="breadcrumb-item active">Jenis Pelanggaran</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h1>Data Jenis Pelanggaran</h1>
    <a href="{{ route('jenis-pelanggaran.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:20px;height:20px" class="me-1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Tambah Jenis Pelanggaran
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table id="jenisPelanggaranTable" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Poin</th>
                    <th>Digunakan</th>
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
    table = $('#jenisPelanggaranTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("jenis-pelanggaran.data") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'nama', name: 'nama' },
            { data: 'kategori_badge', name: 'kategori' },
            { data: 'poin', name: 'poin' },
            { data: 'digunakan', name: 'pelanggaran_count' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });
});
</script>
@endpush
