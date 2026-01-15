<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResponseRequest;
use App\Models\Report;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    /**
     * Menyimpan respons baru pada laporan
     */
    public function store(StoreResponseRequest $request, $reportId)
    {
        $report = Report::findOrFail($reportId);

        // Validasi bahwa user memiliki akses untuk merespons laporan ini
        // Admin bisa merespons semua, Petugas hanya yang ditugaskan kepadanya
        if (Auth::user()->isPetugas() && $report->assigned_to !== Auth::id()) {
            abort(403, 'Anda tidak memiliki izin untuk merespons laporan ini.');
        }

        Response::create([
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return back()->with('success', 'Respons berhasil ditambahkan.');
    }

    /**
     * Hapus respons
     */
    public function destroy($id)
    {
        $response = Response::findOrFail($id);

        // Hanya yang membuat respons atau admin yang bisa menghapus
        if ($response->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus respons ini.');
        }

        $response->delete();

        return back()->with('success', 'Respons berhasil dihapus.');
    }
}
