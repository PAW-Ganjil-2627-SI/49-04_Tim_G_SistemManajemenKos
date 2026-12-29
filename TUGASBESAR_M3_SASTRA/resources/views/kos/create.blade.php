
@extends('layouts.app')

@section('title', 'Tambah Kamar')
@section('section', 'Tambah Kamar')

@section('content')

<div class="form-panel">
    <div class="form-section-heading">
        <h2>Tambah Kamar Baru</h2>
        <p>Lengkapi informasi kamar kos yang ingin ditambahkan.</p>
    </div>

    @if ($errors->any())
        <div class="form-errors">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kos.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="field-group">
                <label for="tipe_kamar">Tipe Kamar</label>
                <input type="text" id="tipe_kamar" name="tipe_kamar"
                    value="{{ old('tipe_kamar') }}"
                    placeholder="Contoh: Kamar Standard" required>
                @error('tipe_kamar')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="ukuran_kamar">Ukuran Kamar</label>
                <input type="text" id="ukuran_kamar" name="ukuran_kamar"
                    value="{{ old('ukuran_kamar') }}"
                    placeholder="Contoh: 3 x 4 meter" required>
                @error('ukuran_kamar')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="harga">Harga Kamar</label>
                <input type="number" id="harga" name="harga"
                    value="{{ old('harga') }}"
                    placeholder="Contoh: 1500000" min="0" required>
                @error('harga')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group field-full">
                <label for="fasilitas">Fasilitas</label>
                <textarea id="fasilitas" name="fasilitas" rows="4"
                    placeholder="Contoh: AC, WiFi, kamar mandi dalam"
                    required>{{ old('fasilitas') }}</textarea>
                @error('fasilitas')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('kos.index') }}" class="button button-secondary">
                Kembali
            </a>
            <button type="submit" class="button button-primary">
                Simpan Kamar
            </button>
        </div>
    </form>
</div>

@endsection
