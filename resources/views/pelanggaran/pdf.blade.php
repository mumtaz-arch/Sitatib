<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pelanggaran</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0 0 5px 0;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #666;
        }
        .info {
            margin-bottom: 15px;
            font-size: 11px;
        }
        .filters {
            margin-bottom: 10px;
            padding: 8px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-ringan { background: #ffc107; color: #333; }
        .badge-sedang { background: #fd7e14; color: white; }
        .badge-berat { background: #dc3545; color: white; }
        .badge-lainnya { background: #6c757d; color: white; }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #666;
        }
        .summary {
            margin-top: 15px;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #ddd;
        }
        .summary h4 {
            margin: 0 0 10px 0;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PELANGGARAN SISWA</h1>
        <p>Sistem Tata Tertib & Poin Pelanggaran Siswa</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB<br>
        <strong>Total Data:</strong> {{ $pelanggaran->count() }} pelanggaran
    </div>

    @if(!empty($filters))
    <div class="filters">
        <strong>Filter:</strong>
        @if(!empty($filters['tanggal_dari']))
            Dari: {{ \Carbon\Carbon::parse($filters['tanggal_dari'])->format('d/m/Y') }}
        @endif
        @if(!empty($filters['tanggal_sampai']))
            Sampai: {{ \Carbon\Carbon::parse($filters['tanggal_sampai'])->format('d/m/Y') }}
        @endif
        @if(!empty($filters['kategori']))
            | Kategori: {{ ucfirst($filters['kategori']) }}
        @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th width="60">Tanggal</th>
                <th width="60">NIS</th>
                <th>Nama Siswa</th>
                <th width="60">Kelas</th>
                <th>Jenis Pelanggaran</th>
                <th width="50">Kategori</th>
                <th width="35">Poin</th>
                <th>Keterangan</th>
                <th width="80">Pencatat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pelanggaran as $index => $p)
            @php
                $pelanggaranNama = $p->jenisPelanggaran?->nama ?? $p->custom_pelanggaran ?? 'Lainnya';
                $kategori = $p->jenisPelanggaran?->kategori ?? 'lainnya';
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                <td>{{ $p->siswa?->nis ?? '-' }}</td>
                <td>{{ $p->siswa?->nama ?? '-' }}</td>
                <td>{{ $p->siswa?->kelas?->nama ?? '-' }}</td>
                <td>{{ $pelanggaranNama }}</td>
                <td style="text-align: center;">
                    <span class="badge badge-{{ $kategori }}">{{ ucfirst($kategori) }}</span>
                </td>
                <td style="text-align: center;">{{ $p->poin }}</td>
                <td>{{ $p->keterangan ?? '-' }}</td>
                <td>{{ $p->user?->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h4>Ringkasan</h4>
        <table style="border: none;">
            <tr style="background: none;">
                <td style="border: none; width: 25%;">
                    <strong>Ringan:</strong> {{ $pelanggaran->filter(fn($p) => ($p->jenisPelanggaran?->kategori ?? '') === 'ringan')->count() }} ({{ $pelanggaran->filter(fn($p) => ($p->jenisPelanggaran?->kategori ?? '') === 'ringan')->sum('poin') }} poin)
                </td>
                <td style="border: none; width: 25%;">
                    <strong>Sedang:</strong> {{ $pelanggaran->filter(fn($p) => ($p->jenisPelanggaran?->kategori ?? '') === 'sedang')->count() }} ({{ $pelanggaran->filter(fn($p) => ($p->jenisPelanggaran?->kategori ?? '') === 'sedang')->sum('poin') }} poin)
                </td>
                <td style="border: none; width: 25%;">
                    <strong>Berat:</strong> {{ $pelanggaran->filter(fn($p) => ($p->jenisPelanggaran?->kategori ?? '') === 'berat')->count() }} ({{ $pelanggaran->filter(fn($p) => ($p->jenisPelanggaran?->kategori ?? '') === 'berat')->sum('poin') }} poin)
                </td>
                <td style="border: none; width: 25%;">
                    <strong>Total Poin:</strong> {{ $pelanggaran->sum('poin') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Dicetak oleh: {{ auth()->user()->name }} | {{ config('app.name') }}
    </div>
</body>
</html>
