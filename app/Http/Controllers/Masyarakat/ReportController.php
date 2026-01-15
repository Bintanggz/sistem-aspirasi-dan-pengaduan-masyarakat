<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Menampilkan form untuk membuat laporan baru
     */
    public function create()
    {
        $categories = Category::all();
        return view('masyarakat.reports.create', compact('categories'));
    }

    /**
     * Menyimpan laporan baru
     */
    public function store(StoreReportRequest $request)
    {
        $validated = $request->validated();

        // Upload gambar jika ada
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reports', 'public');
        }

        // Buat laporan baru
        $report = Report::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'image_path' => $imagePath,
            'status' => 'submitted',
        ]);

        // Buat status log
        ReportStatusLog::create([
            'report_id' => $report->id,
            'status' => 'submitted',
            'changed_by' => Auth::id(),
            'notes' => 'Laporan diajukan oleh masyarakat',
        ]);

        return redirect()
            ->route('masyarakat.reports.show', $report->id)
            ->with('success', 'Laporan berhasil diajukan! Kami akan segera memproses laporan Anda.');
    }

    /**
     * Menampilkan detail laporan
     */
    public function show($id)
    {
        $report = Report::with(['category', 'user', 'assignedUser', 'verifiedBy', 'responses.user', 'statusLogs.changedBy'])
            ->where('user_id', Auth::id()) // Hanya laporan milik user
            ->findOrFail($id);

        return view('masyarakat.reports.show', compact('report'));
    }
}
