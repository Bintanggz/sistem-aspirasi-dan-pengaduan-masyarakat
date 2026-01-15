@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-file-text"></i> Detail Laporan</h2>
            <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Informasi Laporan</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Judul</th>
                        <td>: {{ $report->title }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>: <span class="badge bg-secondary">{{ $report->category->name }}</span></td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>: {{ $report->location }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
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
                    </tr>
                    <tr>
                        <th>Tanggal Diajukan</th>
                        <td>: {{ $report->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @if($report->verified_at)
                    <tr>
                        <th>Tanggal Diverifikasi</th>
                        <td>: {{ $report->verified_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endif
                    @if($report->assignedUser)
                    <tr>
                        <th>Ditugaskan Kepada</th>
                        <td>: {{ $report->assignedUser->name }}</td>
                    </tr>
                    @endif
                </table>

                <hr>

                <h6>Deskripsi Laporan</h6>
                <p>{{ $report->description }}</p>

                @if($report->image_path)
                <hr>
                <h6>Foto Bukti</h6>
                <img src="{{ asset('storage/' . $report->image_path) }}" alt="Foto Bukti" 
                     class="img-fluid rounded" style="max-height: 400px;">
                @endif

                @if($report->action_notes)
                <hr>
                <h6>Catatan Tindakan</h6>
                <div class="alert alert-info">
                    {{ $report->action_notes }}
                </div>
                @endif

                @if($report->completion_proof_image)
                <hr>
                <h6>Bukti Penyelesaian</h6>
                <img src="{{ asset('storage/' . $report->completion_proof_image) }}" alt="Bukti Penyelesaian" 
                     class="img-fluid rounded" style="max-height: 400px;">
                @endif
            </div>
        </div>

        <!-- Responses -->
        @if($report->responses->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-chat-dots"></i> Respons</h5>
            </div>
            <div class="card-body">
                @foreach($report->responses as $response)
                    <div class="mb-3 p-3 bg-light rounded">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <strong>{{ $response->user->name }}</strong>
                            <small class="text-muted">{{ $response->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <p class="mb-0">{{ $response->message }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <!-- Status Log -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Status</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach($report->statusLogs->sortByDesc('created_at') as $log)
                        <li class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-primary">{{ $log->status_label }}</span>
                                <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            @if($log->notes)
                                <small class="text-muted d-block mt-1">{{ $log->notes }}</small>
                            @endif
                            @if($log->changedBy)
                                <small class="text-muted d-block">Oleh: {{ $log->changedBy->name }}</small>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

