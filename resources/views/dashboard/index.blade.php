@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small mb-1">Total Siswa</div>
                    <div class="h3 mb-0">{{ number_format($stats['total_siswa']) }}</div>
                </div>
                <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="card stats-card warning">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small mb-1">Total Pelanggaran</div>
                    <div class="h3 mb-0">{{ number_format($stats['total_pelanggaran']) }}</div>
                </div>
                <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="card stats-card danger">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small mb-1">Pelanggaran Bulan Ini</div>
                    <div class="h3 mb-0">{{ number_format($stats['total_pelanggaran_bulan_ini']) }}</div>
                </div>
                <div class="stats-icon bg-danger bg-opacity-10 text-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="card stats-card success">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small mb-1">Total Poin Bulan Ini</div>
                    <div class="h3 mb-0">{{ number_format($stats['total_poin_bulan_ini']) }}</div>
                </div>
                <div class="stats-icon bg-success bg-opacity-10 text-success">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Monthly Chart -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Grafik Pelanggaran Bulanan {{ date('Y') }}</span>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Top Students -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                Top 5 Siswa Poin Tertinggi
            </div>
            <div class="card-body p-0">
                @if($topSiswa->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($topSiswa as $index => $siswa)
                    <div class="list-group-item d-flex align-items-center gap-3">
                        <div class="badge {{ $index < 3 ? 'bg-danger' : 'bg-secondary' }} rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ $siswa->nama }}</div>
                            <div class="text-muted small">{{ $siswa->kelas->nama }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-warning text-dark">{{ $siswa->total_poin }} poin</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center text-muted py-4">
                    Belum ada data pelanggaran
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Calendar -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                Timeline Pelanggaran
            </div>
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Chart
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'Jumlah Pelanggaran',
                data: @json($chartData['totals']),
                backgroundColor: 'rgba(52, 152, 219, 0.8)',
                borderColor: 'rgba(52, 152, 219, 1)',
                borderWidth: 1
            }, {
                label: 'Total Poin',
                data: @json($chartData['poins']),
                backgroundColor: 'rgba(231, 76, 60, 0.8)',
                borderColor: 'rgba(231, 76, 60, 1)',
                borderWidth: 1,
                type: 'line',
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah' }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    title: { display: true, text: 'Poin' },
                    grid: { drawOnChartArea: false }
                }
            }
        }
    });
    
    // FullCalendar
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listWeek'
        },
        events: '{{ route("dashboard.calendar-events") }}',
        eventClick: function(info) {
            const props = info.event.extendedProps;
            Swal.fire({
                title: info.event.title,
                html: `
                    <div class="text-start">
                        <p><strong>Siswa:</strong> ${props.siswa}</p>
                        <p><strong>Kelas:</strong> ${props.kelas}</p>
                        <p><strong>Pelanggaran:</strong> ${props.pelanggaran}</p>
                        <p><strong>Kategori:</strong> ${props.kategori}</p>
                        <p><strong>Poin:</strong> ${props.poin}</p>
                    </div>
                `,
                confirmButtonColor: '#3498db'
            });
        }
    });
    calendar.render();
});
</script>
@endpush
