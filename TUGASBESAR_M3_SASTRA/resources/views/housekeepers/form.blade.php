@extends('layouts.app')

@section('title', $pageTitle)
@section('section', $pageTitle)

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('housekeepers.index') }}">← Kembali ke daftar housekeeper</a>
            <div class="eyebrow"><span class="eyebrow-line"></span>OPERASIONAL KOS</div>
            <h1>{{ $pageTitle }}</h1>
            <p class="page-subtitle">Lengkapi informasi staf kebersihan agar jadwal dan area tugas kos selalu teratur.</p>
        </div>
    </div>

    <form class="panel form-panel" action="{{ $housekeeper->exists ? route('housekeepers.update', $housekeeper) : route('housekeepers.store') }}" method="POST">
        @csrf
        @if ($housekeeper->exists)
            @method('PUT')
        @endif

        <div class="form-section-heading">
            <span class="form-section-icon"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 4V2.5M16 4V2.5M3 9h18M8 14l2.5 2.5L16 11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div><h2>Informasi housekeeper</h2><p>Data identitas, penugasan area, dan jadwal shift staf.</p></div>
        </div>

        <div class="form-grid">
            <div class="field-group">
                <label for="name">Nama lengkap <span class="required">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $housekeeper->name) }}" placeholder="Contoh: Budi Santoso" maxlength="150" required>
                @error('name')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label for="task">Tugas utama <span class="required">*</span></label>
                <select id="task" name="task" required>
                    <option value="" disabled @selected(old('task', $housekeeper->task) === null)>Pilih tugas utama</option>
                    @foreach ($tasks as $task)
                        <option value="{{ $task }}" @selected(old('task', $housekeeper->task) === $task)>{{ $task }}</option>
                    @endforeach
                </select>
                @error('task')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label for="assigned_area">Area tugas <span class="required">*</span></label>
                <input id="assigned_area" name="assigned_area" type="text" value="{{ old('assigned_area', $housekeeper->assigned_area) }}" placeholder="Contoh: Lantai 1 & Ruang Bersama" maxlength="120" required>
                @error('assigned_area')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label for="shift">Jadwal shift <span class="required">*</span></label>
                <select id="shift" name="shift" required>
                    <option value="" disabled @selected(old('shift', $housekeeper->shift) === null)>Pilih shift kerja</option>
                    @foreach ($shifts as $shift)
                        <option value="{{ $shift }}" @selected(old('shift', $housekeeper->shift) === $shift)>{{ $shift }}</option>
                    @endforeach
                </select>
                @error('shift')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label for="phone">No. telepon / WhatsApp <span class="required">*</span></label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $housekeeper->phone) }}" placeholder="Contoh: 081234567890" maxlength="25" required>
                @error('phone')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label for="status">Status keaktifan <span class="required">*</span></label>
                <select id="status" name="status" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $housekeeper->status ?: 'Aktif') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field-group">
                <label for="joined_date">Tanggal bergabung</label>
                <input id="joined_date" name="joined_date" type="date" value="{{ old('joined_date', $housekeeper->joined_date?->format('Y-m-d')) }}">
                @error('joined_date')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="field-group field-full">
                <label for="notes">Catatan <span class="optional">(opsional)</span></label>
                <textarea id="notes" name="notes" rows="4" maxlength="2000" placeholder="Tambahkan jadwal libur mingguan, kontak darurat, atau catatan tugas lain...">{{ old('notes', $housekeeper->notes) }}</textarea>
                @error('notes')<span class="field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-footer">
            <a class="button button-secondary" href="{{ $housekeeper->exists ? route('housekeepers.show', $housekeeper) : route('housekeepers.index') }}">Batal</a>
            <button class="button button-primary" type="submit">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12.5 4.5 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $submitLabel }}
            </button>
        </div>
    </form>
@endsection