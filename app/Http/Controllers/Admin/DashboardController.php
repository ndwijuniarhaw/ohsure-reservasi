<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Meja;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTipeMeja = Meja::count();
        $mejaTersedia  = Meja::where('stok', '>', 0)->count();
        $mejaPenuh     = Meja::where('stok', 0)->count();
        $totalArea     = Area::count();

        return view('admin.dashboard', compact(
            'totalTipeMeja',
            'mejaTersedia',
            'mejaPenuh',
            'totalArea'
        ));
    }
}