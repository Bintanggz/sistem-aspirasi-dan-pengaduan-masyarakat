@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="bi bi-speedometer2"></i> Dashboard Admin Diskominfo
        </h2>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="card-title text-muted">Total Laporan</h5>
                <h2 class="text-primary">{{ $stats['total_reports'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card submitted">
            <div class="card-body">
                <h5 class="card-title text-muted">Diajukan</h5>
                <h2 class="text-warning">{{ $stats['submitted'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card verified">
            <div class="card-body">
                <h5 class="card-title text-muted">Terverifikasi</h5>
                <h2 class="text-info">{{ $stats['verified'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card in_process">
            <div class="card-body">
                <h5 class="card-title text-muted">Diproses</h5>
                <h2 class="text-primary">{{ $stats['in_process'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mt-3">
        <div class="card stat-card completed">
            <div class="card-body">
                <h5 class="card-title text-muted">Selesai</h5>
                <h2 class="text-success">{{ $stats['completed'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Chart -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Tren Laporan Bulanan (6 Bulan Terakhir)</h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Reports by Category -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Laporan per Kategori</h5>
            </div>
            <div class="card-body">
                @if($reportsByCategory->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($reportsByCategory as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item->name }}
                                <span class="badge bg-primary rounded-pill">{{ $item->total }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">Belum ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Reports -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Laporan Terbaru (Belum Ditugaskan)</h5>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-primary">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                @if($recentReports->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Judul</th>
                                    <th>Pembuat</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentReports as $report)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $report->title }}</td>
                                        <td>{{ $report->user->name }}</td>
                                        <td><span class="badge bg-secondary">{{ $report->category->name }}</span></td>
                                        <td>
                                            @php
                                                $statusClass = match($report->status) {
                                                    'submitted' => 'warning',
                                                    'verified' => 'info',
                                                    'in_process' => 'primary',
                                                    'completed' => 'success',
                                                    default => 'secondary',
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $statusClass }}">{{ $report->status_label }}</span>
                                        </td>
                                        <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.reports.show', $report->id) }}" 
                                               class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Tidak ada laporan terbaru.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Chart Monthly Trends
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Jumlah Laporan',
                data: @json($chartData),
                borderColor: 'rgb(13, 110, 253)',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
</script>
@endpush

