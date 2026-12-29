<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    public function index()
    {
        $kos = Kos::orderBy('id')->get();

        return view('kos.index', compact('kos'));
    }

    public function create()
    {
        return view('kos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe_kamar' => 'required|string|max:50',
            'ukuran_kamar' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
        ]);

        Kos::create($validated);

        return redirect()->route('kos.index')
            ->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kamar = Kos::findOrFail($id);

        return view('kos.edit', compact('kamar'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tipe_kamar' => 'required|string|max:50',
            'ukuran_kamar' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
        ]);

        $kamar = Kos::findOrFail($id);
        $kamar->update($validated);

        return redirect()->route('kos.index')
            ->with('success', 'Kamar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kamar = Kos::findOrFail($id);
        $kamar->delete();

        return redirect()->route('kos.index')
            ->with('success', 'Kamar berhasil dihapus!');
    }
}
