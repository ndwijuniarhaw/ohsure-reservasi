<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $area = Area::withCount('meja')->orderBy('nama_area')->get();

        return view('admin.area.index', compact('area'));
    }

    public function create()
    {
        $area = new Area();

        return view('admin.area.create', compact('area'));
    }

    public function store(Request $request)
    {
        Area::create($this->validasi($request));

        return redirect()->route('admin.area.index')
            ->with('success', 'Area tempat duduk berhasil ditambahkan.');
    }

    public function edit(Area $area)
    {
        return view('admin.area.edit', compact('area'));
    }

    public function update(Request $request, Area $area)
    {
        $area->update($this->validasi($request));

        return redirect()->route('admin.area.index')
            ->with('success', 'Area tempat duduk berhasil diperbarui.');
    }

    public function destroy(Area $area)
    {
        $area->delete();

        return redirect()->route('admin.area.index')
            ->with('success', 'Area "' . $area->nama_area . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_area' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama_area' => 'Nama area',
        ]);
    }
}