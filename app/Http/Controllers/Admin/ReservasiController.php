<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['user', 'meja.area'])
            ->latest()
            ->paginate(10);

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'status' => 'required|in:Dikonfirmasi,Selesai,Dibatalkan',
        ]);

        // Jika dibatalkan dari status aktif, kembalikan stok meja
        if ($request->status === 'Dibatalkan' && $reservasi->status !== 'Dibatalkan') {
            $reservasi->meja->increment('stok', $reservasi->jumlah_unit);
        }

        $reservasi->update(['status' => $request->status]);

        return redirect()->route('admin.reservasi.index')
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }
}