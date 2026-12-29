
@extends('layouts.app')

@section('title', 'Edit Kamar')
@section('section', 'Edit Kamar')

@section('content')

<div class="form-panel">
    <div class="form-section-heading">
        <h2>Edit Informasi Kamar</h2>
        <p>Perbarui informasi kamar kos yang sudah terdaftar.</p>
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

    <form action="{{ route('kos.update', $kamar->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="field-group">
                <label for="tipe_kamar">Tipe Kamar</label>
                <input type="text" id="tipe_kamar" name="tipe_kamar"
                    value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}"
                    required>
                @error('tipe_kamar')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="ukuran_kamar">Ukuran Kamar</label>
                <input type="text" id="ukuran_kamar" name="ukuran_kamar"
                    value="{{ old('ukuran_kamar', $kamar->ukuran_kamar) }}"
                    required>
                @error('ukuran_kamar')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="harga">Harga Kamar</label>
                <input type="number" id="harga" name="harga"
                    value="{{ old('harga', $kamar->harga) }}"
                    min="0" required>
                @error('harga')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group field-full">
                <label for="fasilitas">Fasilitas</label>
                <textarea id="fasilitas" name="fasilitas" rows="4"
                    required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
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
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
