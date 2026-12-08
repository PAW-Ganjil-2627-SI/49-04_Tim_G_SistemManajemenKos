
@extends('layouts.app')

@section('title', 'Tambah Kamar - RuangKos')
@section('page-title', 'Tambah Kamar')

@section('content')

<div class="kos-form-page">

    <div style="margin-bottom:25px;">
        <h2 style="margin-bottom:8px;">Tambah Kamar Baru</h2>
        <p style="color:#9ca3af; font-size:14px;">
            Lengkapi informasi kamar kos yang ingin ditambahkan.
        </p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div style="background:#fff0f0; color:#dc5555; padding:12px; border-radius:7px; margin-bottom:20px;">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul style="padding-left:20px; margin-top:8px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kos.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="tipe_kamar">Tipe Kamar</label>
                <input type="text"
                       id="tipe_kamar"
                       name="tipe_kamar"
                       value="{{ old('tipe_kamar') }}"
                       placeholder="Contoh: Kamar Standard"
                       required>
            </div>

            <div class="form-group">
                <label for="ukuran_kamar">Ukuran Kamar</label>
                <input type="text"
                       id="ukuran_kamar"
                       name="ukuran_kamar"
                       value="{{ old('ukuran_kamar') }}"
                       placeholder="Contoh: 3 x 4 meter"
                       required>
            </div>

            <div class="form-group">
                <label for="harga">Harga Kamar</label>
                <input type="number"
                       id="harga"
                       name="harga"
                       value="{{ old('harga') }}"
                       placeholder="Contoh: 1500000"
                       required>
            </div>

            <div class="form-group">
                <label for="fasilitas">Fasilitas</label>
                <textarea id="fasilitas"
                          name="fasilitas"
                          rows="4"
                          placeholder="Contoh: AC, WiFi, kamar mandi dalam"
                          required>{{ old('fasilitas') }}</textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn">
                    Simpan Kamar
                </button>

                <a href="{{ route('kos.index') }}"
                   class="btn btn-edit">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>
@endsection
