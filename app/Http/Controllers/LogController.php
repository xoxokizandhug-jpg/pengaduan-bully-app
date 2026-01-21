<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class LogController extends Controller
{
    public function index()
    {
        // Only Admin or maybe Kesiswaan can see all logs
        if (Auth::user()->role !== 'Admin' && Auth::user()->role !== 'Kesiswaan') {
             abort(403);
        }

        $logs = Log::with('user')->orderByDesc('created_at')->paginate(20);
        return view('log.index', compact('logs'));
    }

    public function userLog()
    {
        $logs = Log::where('id_user', Auth::id())->orderByDesc('created_at')->paginate(20);
        return view('log.index', compact('logs'));
    }
}
