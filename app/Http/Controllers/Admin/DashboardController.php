<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Aspiration;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalAspirasi   = Aspiration::count();
        $diproses = Aspiration::where('status', 2)->count();
        $selesai  = Aspiration::where('status', 3)->count();

        $penggunaAktif   = User::count();

        // Aspirasi terbaru
        $aspirasiTerbaru = Aspiration::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAspirasi',
            'diproses',
            'selesai',
            'penggunaAktif',
            'aspirasiTerbaru'
        ));
    }
}
