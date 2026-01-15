@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-file-text"></i> Detail Laporan</h2>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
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

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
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
                        <td>: {{ $report->user->name }} ({{ $report->user->email }})</td>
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
                    <tr>
                        <th>Diverifikasi Oleh</th>
                        <td>: {{ $report->verifiedBy->name ?? '-' }}</td>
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

        <!-- Actions -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Tindakan Admin</h5>
            </div>
            <div class="card-body">
                @if($report->status == 'submitted')
                    <form action="{{ route('admin.reports.verify', $report->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Verifikasi Laporan
                        </button>
                    </form>
                @endif

                @if($report->status == 'verified' || $report->status == 'submitted')
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal">
                        <i class="bi bi-person-check"></i> Tugaskan ke Petugas
                    </button>
                @endif

                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#statusModal">
                    <i class="bi bi-arrow-repeat"></i> Ubah Status
                </button>

                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#responseModal">
                    <i class="bi bi-chat-dots"></i> Berikan Respons
                </button>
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
        <div class="card mb-3">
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

<!-- Assign Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.reports.assign', $report->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tugaskan ke Petugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="assigned_to" class="form-label">Pilih Petugas</label>
                        <select class="form-select" id="assigned_to" name="assigned_to" required>
                            <option value="">Pilih Petugas</option>
                            @foreach($petugas as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tugaskan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Status Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.reports.update-status', $report->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Baru</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="submitted" {{ $report->status == 'submitted' ? 'selected' : '' }}>Diajukan</option>
                            <option value="verified" {{ $report->status == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                            <option value="in_process" {{ $report->status == 'in_process' ? 'selected' : '' }}>Diproses</option>
                            <option value="completed" {{ $report->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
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

<!-- Response Modal -->
<div class="modal fade" id="responseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.reports.respond', $report->id) }}" method="POST">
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

