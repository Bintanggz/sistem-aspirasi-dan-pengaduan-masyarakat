@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-file-text"></i> Detail Laporan</h2>
            <a href="{{ route('petugas.reports.index') }}" class="btn btn-secondary">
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
        <!-- Informasi Laporan -->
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
                        <th>Pembuat</th>
                        <td>: {{ $report->user->name }}</td>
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
                <h6>Catatan Tindakan Saya</h6>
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

        <!-- Actions -->
        @if($report->status != 'completed')
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Tindakan Petugas</h5>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#progressModal">
                    <i class="bi bi-pencil"></i> Update Progress
                </button>
                <button type="button" class="btn btn-info mb-2" data-bs-toggle="modal" data-bs-target="#proofModal">
                    <i class="bi bi-upload"></i> Upload Bukti Penyelesaian
                </button>
                <button type="button" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#completeModal">
                    <i class="bi bi-check-circle"></i> Tandai Selesai
                </button>
                <button type="button" class="btn btn-warning mb-2" data-bs-toggle="modal" data-bs-target="#responseModal">
                    <i class="bi bi-chat-dots"></i> Berikan Respons
                </button>
            </div>
        </div>
        @endif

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

<!-- Progress Modal -->
<div class="modal fade" id="progressModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('petugas.reports.update-progress', $report->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Update Progress</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="action_notes" class="form-label">Catatan Tindakan</label>
                        <textarea class="form-control" id="action_notes" name="action_notes" rows="5" required></textarea>
                        <small class="form-text text-muted">Minimal 10 karakter</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Proof Modal -->
<div class="modal fade" id="proofModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('petugas.reports.upload-proof', $report->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload Bukti Penyelesaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="completion_proof_image" class="form-label">Foto Bukti</label>
                        <input type="file" class="form-control" id="completion_proof_image" name="completion_proof_image" 
                               accept="image/jpeg,image/jpg,image/png" required>
                        <small class="form-text text-muted">Format: JPG, JPEG, atau PNG. Maksimal 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Complete Modal -->
<div class="modal fade" id="completeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('petugas.reports.complete', $report->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tandai Selesai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="action_notes" class="form-label">Catatan Penyelesaian</label>
                        <textarea class="form-control" id="action_notes" name="action_notes" rows="5" required></textarea>
                        <small class="form-text text-muted">Minimal 10 karakter</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tandai Selesai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Response Modal -->
<div class="modal fade" id="responseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('petugas.reports.respond', $report->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Berikan Respons</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="message" class="form-label">Pesan</label>
                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Respons</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

