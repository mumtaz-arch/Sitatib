<div class="table-responsive">
    <table class="table table-borderless mb-0">
        <tr>
            <td style="width:140px"><strong>Tanggal</strong></td>
            <td>: {{ $pelanggaran->tanggal->format('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>Siswa</strong></td>
            <td>: {{ $pelanggaran->siswa?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIS</strong></td>
            <td>: {{ $pelanggaran->siswa?->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Kelas</strong></td>
            <td>: {{ $pelanggaran->siswa?->kelas?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jenis Pelanggaran</strong></td>
            <td>: {{ $pelanggaran->jenisPelanggaran?->nama ?? $pelanggaran->custom_pelanggaran ?? 'Lainnya' }}</td>
        </tr>
        <tr>
            <td><strong>Kategori</strong></td>
            <td>: 
                @php
                    $kategori = $pelanggaran->jenisPelanggaran?->kategori ?? 'lainnya';
                    $color = match($kategori) {
                        'ringan' => 'warning',
                        'sedang' => 'orange',
                        'berat' => 'danger',
                        default => 'secondary'
                    };
                @endphp
                <span class="badge bg-{{ $color }}">{{ ucfirst($kategori) }}</span>
            </td>
        </tr>
        <tr>
            <td><strong>Poin</strong></td>
            <td>: <strong class="text-danger">{{ $pelanggaran->poin }}</strong></td>
        </tr>
        <tr>
            <td><strong>Keterangan</strong></td>
            <td>: {{ $pelanggaran->keterangan ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Pencatat</strong></td>
            <td>: {{ $pelanggaran->user?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Dicatat Pada</strong></td>
            <td>: {{ $pelanggaran->created_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>
</div>
