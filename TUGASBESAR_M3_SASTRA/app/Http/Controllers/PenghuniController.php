<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    // Pengecek: penghuni tidak boleh buka data milik orang lain
    private function cekAkses(Penghuni $penghuni): void
    {
        $user = auth()->user();

        abort_if(
            !$user->hasRole(User::ROLE_ADMIN) && $penghuni->user_id !== $user->id,
            403,
            'Ini bukan data Anda.'
        );
    }

    public function index(Request $request)
{
    $user = auth()->user();

    // Dasar data: pemilik lihat semua, penghuni hanya miliknya
    $base = $user->hasRole(User::ROLE_ADMIN)
        ? Penghuni::query()
        : Penghuni::where('user_id', $user->id);

    // Statistik (dari data dasar, belum difilter)
    $stats = [
        'total'     => (clone $base)->count(),
        'laki'      => (clone $base)->where('jk', 'Laki-laki')->count(),
        'perempuan' => (clone $base)->where('jk', 'Perempuan')->count(),
        'pekerjaan' => (clone $base)->distinct('pekerjaan')->count('pekerjaan'),
    ];

    // Pencarian & filter
    $query = clone $base;

    if ($request->filled('q')) {
        $query->where(function ($w) use ($request) {
            $w->where('nama', 'like', '%' . $request->q . '%')
              ->orWhere('nik', 'like', '%' . $request->q . '%');
        });
    }

    if ($request->filled('jk')) {
        $query->where('jk', $request->jk);
    }

    $penghunis = $query->latest()->get();

    return view('penghuni.index', compact('penghunis', 'stats'));
    }

    public function create()
    {
        return view('penghuni.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'nik'           => 'required|digits:16',
            'jk'            => 'required|in:Perempuan,Laki-laki',
            'pekerjaan'     => 'required|string',
            'kontakdarurat' => ['required', 'regex:/^[0-9+\-\s]{8,15}$/'],
        ]);

        // Pemilik data = akun yang sedang login (bukan dari input form)
        $data['user_id'] = auth()->id();

        Penghuni::create($data);

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil ditambahkan!');
    }

    public function show(Penghuni $penghuni)
    {
        $this->cekAkses($penghuni);

        return view('penghuni.show', compact('penghuni'));
    }

    public function edit(Penghuni $penghuni)
    {
        $this->cekAkses($penghuni);

        return view('penghuni.edit', compact('penghuni'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $this->cekAkses($penghuni);

        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'nik'           => 'required|digits:16',
            'jk'            => 'required|in:Perempuan,Laki-laki',
            'pekerjaan'     => 'required|string',
            'kontakdarurat' => ['required', 'regex:/^[0-9+\-\s]{8,15}$/'],
        ]);

        $penghuni->update($data);

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui!');
    }

    public function destroy(Penghuni $penghuni)
    {
        $penghuni->delete();

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus!');
    }
}