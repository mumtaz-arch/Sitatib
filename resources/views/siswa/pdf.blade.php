<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background: #27ae60; color: white; }
        .badge-warning { background: #f39c12; color: white; }
        .badge-danger { background: #e74c3c; color: white; }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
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
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA SISWA</h1>
        <p>Sistem Tata Tertib & Poin Pelanggaran Siswa</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB<br>
        <strong>Total Siswa:</strong> {{ $siswa->count() }} orang
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="80">NIS</th>
                <th>Nama Siswa</th>
                <th width="80">Kelas</th>
                <th width="60">JK</th>
                <th width="60">Total Poin</th>
                <th width="70">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswa as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas->nama }}</td>
                <td>{{ $s->jenis_kelamin == 'L' ? 'L' : 'P' }}</td>
                <td style="text-align: center;">{{ $s->total_poin }}</td>
                <td style="text-align: center;">
                    @if($s->total_poin <= 20)
                        <span class="badge badge-success">Baik</span>
                    @elseif($s->total_poin <= 50)
                        <span class="badge badge-warning">Perhatian</span>
                    @else
                        <span class="badge badge-danger">Kritis</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h4>Ringkasan</h4>
        <table style="border: none;">
            <tr style="background: none;">
                <td style="border: none; width: 33%;">
                    <strong>Baik (0-20):</strong> {{ $siswa->where('total_poin', '<=', 20)->count() }} siswa
                </td>
                <td style="border: none; width: 33%;">
                    <strong>Perhatian (21-50):</strong> {{ $siswa->whereBetween('total_poin', [21, 50])->count() }} siswa
                </td>
                <td style="border: none; width: 33%;">
                    <strong>Kritis (51+):</strong> {{ $siswa->where('total_poin', '>', 50)->count() }} siswa
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Dicetak oleh: {{ auth()->user()->name }} | {{ config('app.name') }}
    </div>
</body>
</html>
