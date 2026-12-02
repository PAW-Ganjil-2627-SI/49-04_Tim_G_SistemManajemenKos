@extends('layouts.app')

@section('title', $housekeeper->name)
@section('section', 'Detail housekeeper')

@section('content')
    @php
        $statusBadgeClass = match ($housekeeper->status) {
            'Aktif' => 'condition-baik',
            'Cuti' => 'condition-perlu-perbaikan',
            default => 'condition-rusak',
        };
    @endphp

    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('housekeepers.index') }}">← Kembali ke daftar housekeeper</a>
            <div class="eyebrow"><span class="eyebrow-line"></span>DETAIL STAF</div>
            <h1>{{ $housekeeper->name }}</h1>
            <p class="page-subtitle">Informasi lengkap staf kebersihan yang bertugas di properti Anda.</p>
        </div>
        <a class="button button-primary" href="{{ route('housekeepers.edit', $housekeeper) }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m14 5 5 5M4 20l4.2-.9L19 8.3 15.7 5 4.9 15.8 4 20Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Ubah housekeeper
        </a>
    </div>

    <section class="panel detail-panel">
        <div class="detail-hero">
            <span class="detail-asset-icon"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 4V2.5M16 4V2.5M3 9h18M8 14l2.5 2.5L16 11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div><span class="category-pill">{{ $housekeeper->task }}</span><h2>{{ $housekeeper->name }}</h2><p>Ditambahkan {{ $housekeeper->created_at->locale('id')->translatedFormat('d F Y') }}</p></div>
            <span class="condition-pill {{ $statusBadgeClass }}"><span></span>{{ $housekeeper->status }}</span>
        </div>
        <div class="detail-grid">
            <div class="detail-item"><span>AREA TUGAS</span><strong>{{ $housekeeper->assigned_area }}</strong></div>
            <div class="detail-item"><span>JADWAL SHIFT</span><strong>{{ $housekeeper->shift }}</strong></div>
            <div class="detail-item"><span>NO. TELEPON</span><strong>{{ $housekeeper->phone }}</strong></div>
            <div class="detail-item"><span>STATUS KEAKTIFAN</span><strong>{{ $housekeeper->status }}</strong></div>
            <div class="detail-item"><span>TANGGAL BERGABUNG</span><strong>{{ $housekeeper->joined_date?->locale('id')->translatedFormat('d F Y') ?? '—' }}</strong></div>
            <div class="detail-item"><span>TERAKHIR DIPERBARUI</span><strong>{{ $housekeeper->updated_at->locale('id')->translatedFormat('d F Y') }}</strong></div>
            <div class="detail-item detail-notes"><span>CATATAN</span><p>{{ $housekeeper->notes ?: 'Tidak ada catatan untuk housekeeper ini.' }}</p></div>
        </div>
        <div class="detail-actions">
            <a class="button button-secondary" href="{{ route('housekeepers.index') }}">Kembali ke daftar</a>
            <form action="{{ route('housekeepers.destroy', $housekeeper) }}" method="POST" onsubmit="return confirm('Hapus data housekeeper ini? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button class="button button-delete" type="submit">Hapus housekeeper</button>
            </form>
        </div>
    </section>
@endsection