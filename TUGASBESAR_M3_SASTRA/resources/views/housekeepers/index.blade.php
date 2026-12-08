@extends('layouts.app')

@section('title', 'Manajemen Housekeeper')
@section('section', 'Manajemen housekeeper')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span>OPERASIONAL KOS</div>
            <h1>Manajemen housekeeper</h1>
            <p class="page-subtitle">Pantau pembagian tugas, area kerja, dan status staf kebersihan kos.</p>
        </div>
        <a class="button button-primary" href="{{ route('housekeepers.create') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Tambah housekeeper
        </a>
    </div>

    <section class="stats-grid" aria-label="Ringkasan housekeeper">
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon icon-lilac"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 4V2.5M16 4V2.5M3 9h18M8 14l2.5 2.5L16 11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="stat-trend">TOTAL STAF</span></div>
            <div class="stat-number">{{ number_format($totalHousekeepers, 0, ',', '.') }} <span>staf</span></div>
            <div class="stat-caption">Total seluruh housekeeper terdaftar</div>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon icon-mint"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/><path d="M5 19.5c0-3.5 3.1-6 7-6s7 2.5 7 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><span class="stat-trend">SIAP TUGAS</span></div>
            <div class="stat-number">{{ number_format($activeCount, 0, ',', '.') }} <span>aktif</span></div>
            <div class="stat-caption">Staf dengan status aktif bertugas</div>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon icon-peach"><svg viewBox="0 0 24 24" fill="none"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/></svg></span><span class="stat-trend">CAKUPAN AREA</span></div>
            <div class="stat-number">{{ number_format($totalAreas, 0, ',', '.') }} <span>area</span></div>
            <div class="stat-caption">Area penugasan yang ditangani</div>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon icon-yellow"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5 21 20H3l9-16.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 9v4.5M12 17h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span><span class="stat-trend">BERHALANGAN</span></div>
            <div class="stat-number">{{ number_format($unavailableCount, 0, ',', '.') }} <span>staf</span></div>
            <div class="stat-caption">Staf sedang cuti atau nonaktif</div>
        </article>
    </section>

    <section class="panel asset-panel">
        <div class="panel-heading">
            <div>
                <h2>Daftar housekeeper</h2>
                <p>Semua staf kebersihan yang tercatat di properti Anda.</p>
            </div>
            <span class="record-count">{{ $housekeepers->total() }} staf</span>
        </div>

        <form class="filter-bar" action="{{ route('housekeepers.index') }}" method="GET">
            <label class="search-box">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama, area tugas, atau no. telepon..." aria-label="Cari housekeeper">
            </label>
            <label class="select-wrap">
                <span class="sr-only">Filter tugas</span>
                <select name="task">
                    <option value="">Semua tugas</option>
                    @foreach ($tasks as $task)
                        <option value="{{ $task }}" @selected($selectedTask === $task)>{{ $task }}</option>
                    @endforeach
                </select>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </label>
            <label class="select-wrap">
                <span class="sr-only">Filter status</span>
                <select name="status">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </label>
            <button class="button button-filter" type="submit">Terapkan</button>
            @if ($search || $selectedTask || $selectedStatus)
                <a class="clear-filter" href="{{ route('housekeepers.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="asset-table">
                <thead>
                    <tr><th>NAMA STAF</th><th>TUGAS UTAMA</th><th>AREA TUGAS</th><th>SHIFT</th><th>NO. TELEPON</th><th>STATUS</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($housekeepers as $housekeeper)
                        @php
                            $statusBadgeClass = match ($housekeeper->status) {
                                'Aktif' => 'condition-baik',
                                'Cuti' => 'condition-perlu-perbaikan',
                                default => 'condition-rusak',
                            };
                        @endphp
                        <tr>
                            <td>
                                <a class="asset-name" href="{{ route('housekeepers.show', $housekeeper) }}">{{ $housekeeper->name }}</a>
                                <span class="asset-date">Bergabung {{ ($housekeeper->joined_date ?? $housekeeper->created_at)->locale('id')->translatedFormat('d M Y') }}</span>
                            </td>
                            <td><span class="category-pill">{{ $housekeeper->task }}</span></td>
                            <td><span class="location-cell"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6"/></svg>{{ $housekeeper->assigned_area }}</span></td>
                            <td><span class="quantity-cell">{{ $housekeeper->shift }}</span></td>
                            <td><span class="price-cell">{{ $housekeeper->phone }}</span></td>
                            <td><span class="condition-pill {{ $statusBadgeClass }}"><span></span>{{ $housekeeper->status }}</span></td>
                            <td class="action-cell">
                                <a class="icon-button" href="{{ route('housekeepers.show', $housekeeper) }}" aria-label="Lihat {{ $housekeeper->name }}" title="Lihat detail">
                                    <svg viewBox="0 0 24 24" fill="none"><path d="M2.8 12s3.2-6 9.2-6 9.2 6 9.2 6-3.2 6-9.2 6-9.2-6-9.2-6Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/></svg>
                                </a>
                                <a class="icon-button" href="{{ route('housekeepers.edit', $housekeeper) }}" aria-label="Ubah {{ $housekeeper->name }}" title="Ubah housekeeper">
                                    <svg viewBox="0 0 24 24" fill="none"><path d="m14 5 5 5M4 20l4.2-.9L19 8.3 15.7 5 4.9 15.8 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </a>
                                <form action="{{ route('housekeepers.destroy', $housekeeper) }}" method="POST" onsubmit="return confirm('Hapus data housekeeper ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-button icon-danger" type="submit" aria-label="Hapus {{ $housekeeper->name }}" title="Hapus housekeeper">
                                        <svg viewBox="0 0 24 24" fill="none"><path d="M4.5 7h15M10 11v6M14 11v6M6.5 7l.8 13h9.4l.8-13M9 7V4.5h6V7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty-cell" colspan="7">
                            <div class="empty-state">
                                <span class="empty-icon"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 4V2.5M16 4V2.5M3 9h18M8 14l2.5 2.5L16 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <strong>{{ $search || $selectedTask || $selectedStatus ? 'Housekeeper tidak ditemukan' : 'Belum ada data housekeeper' }}</strong>
                                <p>{{ $search || $selectedTask || $selectedStatus ? 'Coba ubah kata kunci atau filter pencarian Anda.' : 'Mulai catat daftar staf kebersihan kos agar pembagian tugas lebih teratur.' }}</p>
                                @if (! $search && ! $selectedTask && ! $selectedStatus)
                                    <a class="button button-primary button-small" href="{{ route('housekeepers.create') }}">Tambah housekeeper pertama</a>
                                @endif
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($housekeepers->hasPages())
            <div class="pagination-wrap">{{ $housekeepers->links() }}</div>
        @endif
    </section>
@endsection