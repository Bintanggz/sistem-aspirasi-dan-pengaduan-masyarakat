<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResponseRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Report;
use App\Models\ReportStatusLog;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Menampilkan daftar laporan yang ditugaskan
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->assignedReports()
            ->with(['user', 'category', 'statusLogs']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(15);

        return view('petugas.reports.index', compact('reports'));
    }

    /**
     * Menampilkan detail laporan
     */
    public function show($id)
    {
        $user = Auth::user();

        // Hanya bisa melihat laporan yang ditugaskan ke petugas ini
        $report = Report::with([
            'user',
            'category',
            'assignedUser',
            'verifiedBy',
            'responses.user',
            'statusLogs.changedBy'
        ])
        ->where('assigned_to', $user->id)
        ->findOrFail($id);

        return view('petugas.reports.show', compact('report'));
    }

    /**
     * Update progress penanganan laporan
     */
    public function updateProgress(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'action_notes' => 'required|string|min:10',
        ], [
            'action_notes.required' => 'Catatan tindakan wajib diisi.',
            'action_notes.min' => 'Catatan tindakan minimal 10 karakter.',
        ]);

        $report = Report::where('assigned_to', $user->id)->findOrFail($id);

        $report->update([
            'action_notes' => $request->action_notes,
        ]);

        // Buat status log
        ReportStatusLog::create([
            'report_id' => $report->id,
            'status' => $report->status,
            'changed_by' => $user->id,
            'notes' => 'Progress diperbarui: ' . $request->action_notes,
        ]);

        return back()->with('success', 'Progress laporan berhasil diperbarui.');
    }

    /**
     * Upload bukti penyelesaian
     */
    public function uploadProof(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'completion_proof_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'completion_proof_image.required' => 'Bukti penyelesaian wajib diupload.',
            'completion_proof_image.image' => 'File yang diupload harus berupa gambar.',
            'completion_proof_image.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'completion_proof_image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $report = Report::where('assigned_to', $user->id)->findOrFail($id);

        // Hapus gambar lama jika ada
        if ($report->completion_proof_image) {
            Storage::disk('public')->delete($report->completion_proof_image);
        }

        // Upload gambar baru
        $imagePath = $request->file('completion_proof_image')->store('completion-proofs', 'public');

        $report->update([
            'completion_proof_image' => $imagePath,
        ]);

        // Buat status log
        ReportStatusLog::create([
            'report_id' => $report->id,
            'status' => $report->status,
            'changed_by' => $user->id,
            'notes' => 'Bukti penyelesaian diupload',
        ]);

        return back()->with('success', 'Bukti penyelesaian berhasil diupload.');
    }

    /**
     * Update status menjadi selesai
     */
    public function complete(Request $request, $id)
    {
        $user = Auth::user();

        $request->validate([
            'action_notes' => 'required|string|min:10',
        ], [
            'action_notes.required' => 'Catatan penyelesaian wajib diisi.',
            'action_notes.min' => 'Catatan penyelesaian minimal 10 karakter.',
        ]);

        $report = Report::where('assigned_to', $user->id)->findOrFail($id);

        $report->update([
            'status' => 'completed',
            'action_notes' => $request->action_notes,
        ]);

        // Buat status log
        ReportStatusLog::create([
            'report_id' => $report->id,
            'status' => 'completed',
            'changed_by' => $user->id,
            'notes' => 'Laporan diselesaikan: ' . $request->action_notes,
        ]);

        return redirect()
            ->route('petugas.reports.index')
            ->with('success', 'Laporan berhasil ditandai sebagai selesai.');
    }

    /**
     * Berikan respons pada laporan
     */
    public function respond(StoreResponseRequest $request, $id)
    {
        $user = Auth::user();

        $report = Report::where('assigned_to', $user->id)->findOrFail($id);

        Response::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Respons berhasil ditambahkan.');
    }
}
