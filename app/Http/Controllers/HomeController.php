<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman welcome dengan statistik real-time
     */
    public function index()
    {
        // Ambil statistik real-time dari database
        $totalReports = Report::count();
        $completedReports = Report::where('status', 'completed')->count();
        $inProcessReports = Report::where('status', 'in_process')->count();
        $completionRate = $totalReports > 0 
            ? round(($completedReports / $totalReports) * 100) 
            : 0;

        return view('welcome', compact(
            'totalReports',
            'completedReports',
            'inProcessReports',
            'completionRate'
        ));
    }
}

