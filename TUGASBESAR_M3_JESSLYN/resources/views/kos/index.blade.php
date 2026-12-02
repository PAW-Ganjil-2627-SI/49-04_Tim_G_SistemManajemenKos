
@extends('layouts.app')

@section('title', 'Master Kamar - RuangKos')
@section('page-title', 'Master Kamar')

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h2 style="margin-bottom:8px;">Daftar Kamar</h2>
            <p style="color:#9ca3af; font-size:14px;">
                Informasi dan pengelolaan kamar kos.
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('kos.create') }}" class="btn">
                + Tambah Kamar
            </a>
        @endif
    </div>

    @if(session('success'))
        <p style="color:green; margin-bottom:15px;">
            {{ session('success') }}
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipe Kamar</th>
                <th>Ukuran</th>
                <th>Harga</th>
                <th>Fasilitas</th>

                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($kos as $kamar)
                <tr>
                    <td>{{ $kamar->id }}</td>
                    <td>{{ $kamar->tipe_kamar }}</td>
                    <td>{{ $kamar->ukuran_kamar }}</td>
                    <td>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
                    <td>{{ $kamar->fasilitas }}</td>

                    @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('kos.edit', $kamar->id) }}"
                               class="btn btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('kos.destroy', $kamar->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#9ca3af;">
                        Belum ada data kamar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
