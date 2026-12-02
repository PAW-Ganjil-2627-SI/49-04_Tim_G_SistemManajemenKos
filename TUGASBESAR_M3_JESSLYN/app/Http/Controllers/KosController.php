<?php

namespace App\Http\Controllers;

use App\Models\kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    public function index()
    {
        $kos = Kos::all();

        return view('kos.index', compact('kos'));
    }

    public function create()
    {
        return view('kos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe_kamar' => 'required',
            'ukuran_kamar' => 'required',
            'harga' => 'required|numeric',
            'fasilitas' => 'required',
        ]);

        Kos::create($request->only([
            'tipe_kamar',
            'ukuran_kamar',
            'harga',
            'fasilitas',
        ]));

        return redirect('/')->with(
            'success', 
            'Kamar berhasil ditambahkan!'
        );
    }

    public function destroy($id)
{
    $kos = Kos::findOrFail($id);
    $kos->delete();

    return redirect('/')->with('success', 'Kamar berhasil dihapus!');
}

    
public function edit($id)
{
    $kamar = Kos::findOrFail($id);

    return view('kos.edit', compact('kamar'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'tipe_kamar' => 'required',
        'ukuran_kamar' => 'required',
        'harga' => 'required|numeric',
        'fasilitas' => 'required',
    ]);

    $kos = Kos::findOrFail($id);

    $kos->update($request->only([
        'tipe_kamar',
        'ukuran_kamar',
        'harga',
        'fasilitas',
    ]));

    return redirect('/')->with('success', 'Kamar berhasil diperbarui!');
}
}