<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Pengaduan;
use App\Models\Menu;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Stats for Monthly Report
        $now = Carbon::now();
        $thisMonth = $now->month;
        $thisYear = $now->year;
        
        $lastMonthDate = $now->copy()->subMonth();
        $lastMonth = $lastMonthDate->month;
        $lastMonthYear = $lastMonthDate->year;

        $countThisMonth = Pengaduan::whereYear('tanggal', $thisYear)
                                   ->whereMonth('tanggal', $thisMonth)
                                   ->count();

        $countLastMonth = Pengaduan::whereYear('tanggal', $lastMonthYear)
                                   ->whereMonth('tanggal', $lastMonth)
                                   ->count();

        return view('dashboard', [
            'countThisMonth' => $countThisMonth,
            'countLastMonth' => $countLastMonth,
        ]);
    }
}
