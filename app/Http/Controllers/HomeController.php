<?php

namespace App\Http\Controllers;

use App\Models\Meja;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('user.home');
    }

    public function katalogMeja()
    {
        $meja = Meja::with('area')->orderBy('area_id')->orderBy('kapasitas')->get();

        return view('user.meja.katalog', compact('meja'));
    }
}