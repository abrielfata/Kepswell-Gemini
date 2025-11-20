<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LiveSession;

class DashboardController extends Controller
{
    public function index()
    {
        // Tampilkan semua live session (nanti akan kita isi datanya via Telegram)
        $sessions = LiveSession::with(['host', 'asset'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('manager.dashboard', compact('sessions'));
    }
}