<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
    $totalPendapatan = Pembayaran::sum('jumlah');
    return view('dashboard.index', compact('totalPendapatan'));
}
}
