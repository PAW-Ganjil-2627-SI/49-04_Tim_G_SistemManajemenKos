
@extends('layouts.app')

@section('title', 'Master Kamar')
@section('section', 'Master Kamar')

@section('content')

    <!-- JUDUL HALAMAN -->
    <div class="page-heading">
        <div>
            <div class="eyebrow">
                <span class="eyebrow-line"></span>
                MANAJEMEN PROPERTI
            </div>

            <h1>Master Kamar Kos</h1>

            <p class="page-subtitle">
                Kelola data kamar, ukuran, harga, dan fasilitas kos.
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('kos.create') }}"
               class="button button-primary">
                + Tambah Kamar
            </a>
        @endif
    </div>


    <!-- TABEL DATA KAMAR -->
    <div class="panel">

        <div class="panel-heading">
            <div>
                <h2>Daftar Kamar</h2>

                <p>
                    Informasi seluruh kamar yang tersedia.
                </p>
            </div>

            <span class="record-count">
                {{ $kos->count() }} Kamar
            </span>
        </div>

        <div class="table-wrap">

            <table class="asset-table kos-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TIPE KAMAR</th>
                        <th>UKURAN</th>
                        <th>HARGA</th>
                        <th>FASILITAS</th>

                        @if(auth()->user()->role === 'admin')
                            <th>AKSI</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse ($kos as $kamar)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong class="asset-name">
                                    {{ $kamar->tipe_kamar }}
                                </strong>
                            </td>

                            <td>
                                {{ $kamar->ukuran_kamar }}
                            </td>

                            <td>
                                Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $kamar->fasilitas }}
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <a href="{{ route('kos.edit', $kamar->id) }}"
                                       class="button button-secondary button-small">
                                        Edit
                                    </a>

                                    <form action="{{ route('kos.destroy', $kamar->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="button button-delete button-small">
                                            Hapus
                                        </button>

                                    </form>
                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}"
                                class="empty-cell">

                                <div class="empty-state">
                                    <div class="empty-icon">⌂</div>

                                    <strong>Belum Ada Data Kamar</strong>

                                    <p>
                                        Data kamar kos belum tersedia.
                                    </p>

                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('kos.create') }}"
                                           class="button button-primary">
                                            + Tambah Kamar Pertama
                                        </a>
                                    @endif
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
