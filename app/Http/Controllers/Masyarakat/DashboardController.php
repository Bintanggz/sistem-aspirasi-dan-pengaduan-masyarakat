<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Masyarakat
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil semua laporan yang dibuat oleh user
        $reports = $user->reports()
            ->with(['category', 'assignedUser', 'statusLogs'])
            ->latest()
            ->paginate(10);

        // Statistik laporan user
        $stats = [
            'total' => $user->reports()->count(),
            'submitted' => $user->reports()->where('status', 'submitted')->count(),
            'verified' => $user->reports()->where('status', 'verified')->count(),
            'in_process' => $user->reports()->where('status', 'in_process')->count(),
            'completed' => $user->reports()->where('status', 'completed')->count(),
        ];

        return view('masyarakat.dashboard', compact('reports', 'stats'));
    }
}
