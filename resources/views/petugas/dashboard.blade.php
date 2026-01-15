@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="bi bi-speedometer2"></i> Dashboard Petugas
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
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="card-title text-muted">Total Ditugaskan</h5>
                <h2 class="text-primary">{{ $stats['total_assigned'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card in_process">
            <div class="card-body">
                <h5 class="card-title text-muted">Sedang Diproses</h5>
                <h2 class="text-primary">{{ $stats['in_process'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card completed">
            <div class="card-body">
                <h5 class="card-title text-muted">Selesai</h5>
                <h2 class="text-success">{{ $stats['completed'] }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Laporan yang Ditugaskan -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Laporan yang Ditugaskan kepada Saya</h5>
                <a href="{{ route('petugas.reports.index') }}" class="btn btn-sm btn-primary">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                @if($assignedReports->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Judul</th>
                                    <th>Pembuat</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignedReports as $report)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ Str::limit($report->title, 30) }}</td>
                                        <td>{{ $report->user->name }}</td>
                                        <td><span class="badge bg-secondary">{{ $report->category->name }}</span></td>
                                        <td>{{ Str::limit($report->location, 20) }}</td>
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
                                            <a href="{{ route('petugas.reports.show', $report->id) }}" 
                                               class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $assignedReports->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Tidak ada laporan yang ditugaskan kepada Anda.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

