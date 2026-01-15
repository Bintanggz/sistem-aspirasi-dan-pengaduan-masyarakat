<?php

namespace App\Http\Controllers\Kepala;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Kepala (read-only)
     */
    public function index()
    {
        // Statistik keseluruhan
        $stats = [
            'total_reports' => Report::count(),
            'submitted' => Report::where('status', 'submitted')->count(),
            'verified' => Report::where('status', 'verified')->count(),
            'in_process' => Report::where('status', 'in_process')->count(),
            'completed' => Report::where('status', 'completed')->count(),
        ];

        // Data untuk chart bulanan (6 bulan terakhir)
        $monthlyData = Report::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Format data untuk Chart.js
        $chartLabels = $monthlyData->pluck('month')->toArray();
        $chartData = $monthlyData->pluck('total')->toArray();

        // Laporan per kategori
        $reportsByCategory = DB::table('reports')
            ->join('categories', 'reports.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->get();

        // Laporan terbaru
        $recentReports = Report::with(['user', 'category', 'assignedUser'])
            ->latest()
            ->take(10)
            ->get();

        return view('kepala.dashboard', compact('stats', 'chartLabels', 'chartData', 'reportsByCategory', 'recentReports'));
    }
}
