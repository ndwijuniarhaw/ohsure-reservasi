<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MejaController extends Controller
{
    public function index(Request $request)
    {
        $meja = Meja::with('area')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_meja', 'like', "%{$cari}%"))
            ->orderBy('area_id')
            ->orderBy('kapasitas')
            ->paginate(10)
            ->withQueryString();

        return view('admin.data-meja', compact('meja'));
    }

    public function create()
    {
        $area = Area::orderBy('nama_area')->get();
        $meja = new Meja();

        return view('admin.meja.create', compact('area', 'meja'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('meja', 'public');
        }

        Meja::create($data);

        return redirect()->route('admin.meja.index')
            ->with('success', 'Data tempat duduk berhasil ditambahkan.');
    }

    public function show(Meja $meja)
    {
        return view('admin.meja.show', compact('meja'));
    }

    public function edit(Meja $meja)
    {
        $area = Area::orderBy('nama_area')->get();

        return view('admin.meja.edit', compact('meja', 'area'));
    }

    public function update(Request $request, Meja $meja)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($meja);
            $data['foto'] = $request->file('foto')->store('meja', 'public');
        }

        $meja->update($data);

        return redirect()->route('admin.meja.index')
            ->with('success', 'Data tempat duduk berhasil diperbarui.');
    }

    public function destroy(Meja $meja)
    {
        $this->hapusFoto($meja);
        $meja->delete();

        return redirect()->route('admin.meja.index')
            ->with('success', 'Tempat duduk "' . $meja->nama_meja . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'area_id'       => 'required|exists:area,id',
            'nama_meja'     => 'required|string|max:100',
            'kapasitas'     => 'required|integer|min:1',
            'harga_booking' => 'required|integer|min:0',
            'minimal_order' => 'required|integer|min:0',
            'stok'          => 'required|integer|min:0',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas maksimal.',
            'min'      => ':attribute tidak boleh kurang dari :min.',
            'exists'   => 'Area yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => ':attribute harus berformat JPG atau PNG.',
        ], [
            'area_id'       => 'Area',
            'nama_meja'     => 'Nama / tipe meja',
            'kapasitas'     => 'Kapasitas',
            'harga_booking' => 'Biaya booking',
            'minimal_order' => 'Minimal order',
            'stok'          => 'Unit tersedia',
            'foto'          => 'Foto meja',
        ]);

        unset($data['foto']);

        return $data;
    }

    private function hapusFoto(Meja $meja): void
    {
        if ($meja->foto) {
            Storage::disk('public')->delete($meja->foto);
        }
    }
}