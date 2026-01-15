<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Admin dengan statistik dan chart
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

        // Laporan terbaru (belum diassign)
        $recentReports = Report::with(['user', 'category'])
            ->whereNull('assigned_to')
            ->latest()
            ->take(10)
            ->get();

        // Laporan per kategori
        $reportsByCategory = DB::table('reports')
            ->join('categories', 'reports.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->get();

        return view('admin.dashboard', compact('stats', 'chartLabels', 'chartData', 'recentReports', 'reportsByCategory'));
    }
}
