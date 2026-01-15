<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResponseRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Report;
use App\Models\ReportStatusLog;
use App\Models\Response;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Menampilkan daftar semua laporan
     */
    public function index(Request $request)
    {
        $query = Report::with(['user', 'category', 'assignedUser', 'verifiedBy']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $reports = $query->latest()->paginate(15);

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Menampilkan detail laporan
     */
    public function show($id)
    {
        $report = Report::with([
            'user', 
            'category', 
            'assignedUser', 
            'verifiedBy',
            'responses.user',
            'statusLogs.changedBy'
        ])->findOrFail($id);

        // Ambil daftar Petugas untuk dropdown assign
        $petugas = User::whereHas('role', function($q) {
            $q->where('name', 'Petugas');
        })->get();

        return view('admin.reports.show', compact('report', 'petugas'));
    }

    /**
     * Verifikasi laporan
     */
    public function verify($id)
    {
        $report = Report::findOrFail($id);

        if ($report->status !== 'submitted') {
            return back()->with('error', 'Hanya laporan dengan status "Diajukan" yang dapat diverifikasi.');
        }

        $report->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        // Buat status log
        ReportStatusLog::create([
            'report_id' => $report->id,
            'status' => 'verified',
            'changed_by' => Auth::id(),
            'notes' => 'Laporan telah diverifikasi oleh admin',
        ]);

        return back()->with('success', 'Laporan berhasil diverifikasi.');
    }

    /**
     * Assign laporan ke Petugas
     */
    public function assign(Request $request, $id)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ], [
            'assigned_to.required' => 'Petugas wajib dipilih.',
            'assigned_to.exists' => 'Petugas yang dipilih tidak valid.',
        ]);

        $report = Report::findOrFail($id);
        
        // Pastikan user yang dipilih adalah Petugas
        $petugas = User::findOrFail($request->assigned_to);
        if (!$petugas->isPetugas()) {
            return back()->with('error', 'User yang dipilih bukan Petugas.');
        }

        $report->update([
            'assigned_to' => $request->assigned_to,
            'status' => 'in_process',
        ]);

        // Buat status log
        ReportStatusLog::create([
            'report_id' => $report->id,
            'status' => 'in_process',
            'changed_by' => Auth::id(),
            'notes' => 'Laporan ditugaskan kepada ' . $petugas->name,
        ]);

        return back()->with('success', 'Laporan berhasil ditugaskan kepada ' . $petugas->name . '.');
    }

    /**
     * Update status laporan
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:submitted,verified,in_process,completed',
        ]);

        $report = Report::findOrFail($id);
        $oldStatus = $report->status;

        $report->update([
            'status' => $request->status,
        ]);

        // Buat status log
        ReportStatusLog::create([
            'report_id' => $report->id,
            'status' => $request->status,
            'changed_by' => Auth::id(),
            'notes' => "Status diubah dari {$oldStatus} menjadi {$request->status} oleh admin",
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    /**
     * Berikan respons pada laporan
     */
    public function respond(StoreResponseRequest $request, $id)
    {
        $report = Report::findOrFail($id);

        Response::create([
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return back()->with('success', 'Respons berhasil ditambahkan.');
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf()
    {
        // Akan diimplementasikan dengan library PDF (contoh: dompdf/barryvdh-laravel-dompdf)
        // Untuk sekarang return view
        $reports = Report::with(['user', 'category'])->latest()->get();
        return view('admin.reports.export-pdf', compact('reports'));
    }

    /**
     * Export laporan ke Excel
     */
    public function exportExcel()
    {
        // Akan diimplementasikan dengan library Excel (contoh: maatwebsite/excel)
        // Untuk sekarang return view
        $reports = Report::with(['user', 'category'])->latest()->get();
        return view('admin.reports.export-excel', compact('reports'));
    }
}
