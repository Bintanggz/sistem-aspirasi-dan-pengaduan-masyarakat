@extends('layouts.app')

@section('title', 'Dashboard Masyarakat')

@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <h2 class="mb-4">
            <i class="bi bi-house-door"></i> Dashboard Masyarakat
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
                <h2 class="text-primary">{{ $stats['total'] }}</h2>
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

<!-- Action Buttons -->
<div class="row mb-4">
    <div class="col-md-12">
        <a href="{{ route('masyarakat.reports.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajukan Laporan Baru
        </a>
    </div>
</div>

<!-- Daftar Laporan -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Laporan Saya</h5>
            </div>
            <div class="card-body">
                @if($reports->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $report->title }}</td>
                                        <td><span class="badge bg-secondary">{{ $report->category->name }}</span></td>
                                        <td>{{ $report->location }}</td>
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
                                            <a href="{{ route('masyarakat.reports.show', $report->id) }}" 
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
                        {{ $reports->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Anda belum mengajukan laporan. 
                        <a href="{{ route('masyarakat.reports.create') }}">Ajukan laporan pertama Anda</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

