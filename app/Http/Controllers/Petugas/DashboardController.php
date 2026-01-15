<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Petugas
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil laporan yang ditugaskan ke petugas ini
        $assignedReports = $user->assignedReports()
            ->with(['user', 'category', 'statusLogs'])
            ->latest()
            ->paginate(10);

        // Statistik laporan yang ditugaskan
        $stats = [
            'total_assigned' => $user->assignedReports()->count(),
            'in_process' => $user->assignedReports()->where('status', 'in_process')->count(),
            'completed' => $user->assignedReports()->where('status', 'completed')->count(),
        ];

        return view('petugas.dashboard', compact('assignedReports', 'stats'));
    }
}
