<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function index()
    {
        return view('host.upload');
    }

    public function store(Request $request)
    {
        // Nanti kita isi logika upload manual (cadangan jika Telegram bot down)
        return back()->with('success', 'Fitur upload manual akan segera tersedia!');
    }
}