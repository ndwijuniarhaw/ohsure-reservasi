<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    // Halaman khusus user: Riwayat Reservasi Saya
    public function index()
    {
        $reservasi = Reservasi::with('meja.area')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.reservasi.index', compact('reservasi'));
    }

    // Form pilih jadwal & jumlah unit meja sebelum masuk keranjang
    public function create(Meja $meja)
    {
        if ($meja->stok < 1) {
            return redirect()->route('user.katalog-meja')
                ->with('error', 'Maaf, stok meja ini sedang penuh.');
        }

        return view('user.reservasi.create', compact('meja'));
    }

    // Simpan pesanan sementara ke Session Keranjang
    public function tambahKeranjang(Request $request, Meja $meja)
    {
        $data = $request->validate([
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_reservasi'     => 'required',
            'jumlah_unit'       => 'required|integer|min:1|max:' . $meja->stok,
            'catatan'           => 'nullable|string|max:255',
        ], [
            'tanggal_reservasi.after_or_equal' => 'Tanggal reservasi minimal hari ini.',
            'jumlah_unit.max'                  => 'Jumlah unit melebihi stok tersedia (' . $meja->stok . ' unit).',
        ]);

        $keranjang = session()->get('keranjang_reservasi', []);

        $keranjang[$meja->id] = [
            'meja_id'           => $meja->id,
            'nama_meja'         => $meja->nama_meja,
            'nama_area'         => $meja->area->nama_area,
            'harga_booking'     => $meja->harga_booking,
            'minimal_order'     => $meja->minimal_order,
            'tanggal_reservasi' => $data['tanggal_reservasi'],
            'jam_reservasi'     => $data['jam_reservasi'],
            'jumlah_unit'       => (int) $data['jumlah_unit'],
            'total_harga'       => $meja->harga_booking * (int) $data['jumlah_unit'],
            'catatan'           => $data['catatan'] ?? '-',
        ];

        session()->put('keranjang_reservasi', $keranjang);

        return redirect()->route('user.keranjang')
            ->with('success', 'Meja berhasil ditambahkan ke keranjang reservasi.');
    }

    // Halaman Keranjang Reservasi (membaca dari Session)
    public function keranjang()
    {
        $keranjang = session()->get('keranjang_reservasi', []);

        return view('user.reservasi.keranjang', compact('keranjang'));
    }

    // Hapus satu item dari Session Keranjang
    public function hapusKeranjang(int $mejaId)
    {
        $keranjang = session()->get('keranjang_reservasi', []);
        unset($keranjang[$mejaId]);
        session()->put('keranjang_reservasi', $keranjang);

        return redirect()->route('user.keranjang')
            ->with('success', 'Item dihapus dari keranjang.');
    }

    // Proses Checkout: Simpan ke database & kurangi stok meja
    public function checkout()
    {
        $keranjang = session()->get('keranjang_reservasi', []);

        if (empty($keranjang)) {
            return redirect()->route('user.katalog-meja')
                ->with('error', 'Keranjang reservasi masih kosong.');
        }

        DB::transaction(function () use ($keranjang) {
            foreach ($keranjang as $item) {
                $meja = Meja::lockForUpdate()->findOrFail($item['meja_id']);

                if ($meja->stok < $item['jumlah_unit']) {
                    abort(400, 'Stok ' . $meja->nama_meja . ' tidak mencukupi.');
                }

                Reservasi::create([
                    'user_id'           => Auth::id(),
                    'meja_id'           => $meja->id,
                    'tanggal_reservasi' => $item['tanggal_reservasi'],
                    'jam_reservasi'     => $item['jam_reservasi'],
                    'jumlah_unit'       => $item['jumlah_unit'],
                    'total_harga'       => $item['total_harga'],
                    'catatan'           => $item['catatan'],
                    'status'            => 'Dikonfirmasi',
                ]);

                // Kurangi stok meja di database sesuai jumlah yang di-checkout
                $meja->decrement('stok', $item['jumlah_unit']);
            }
        });

        session()->forget('keranjang_reservasi');

        return redirect()->route('user.reservasi.index')
            ->with('success', 'Checkout berhasil! Reservasi kamu sudah dikonfirmasi dan stok meja otomatis diperbarui.');
    }
}