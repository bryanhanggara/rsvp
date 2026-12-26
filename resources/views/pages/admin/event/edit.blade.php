@extends('layouts.app')

@section('title', 'Edit Acara')

@section('main')
    <div style="margin-bottom:14px">
        <a href="{{ route('event.index') }}" class="btn btn-ghost btn-sm">
            <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M19 12H5m6 6-6-6 6-6"/></svg>
            Kembali ke daftar acara
        </a>
    </div>

    <div class="panel" style="max-width:760px">
        <div class="panel-head">
            <div>
                <h3>Edit acara</h3>
                <p>Periode saat ini: {{ $event->priode }}</p>
            </div>
        </div>

        <form action="{{ route('event.update', $event->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Nama acara</label>
                <input id="name" type="text" name="name" value="{{ old('name', $event->name) }}" class="input @error('name') is-invalid @enderror" required>
                @error('name')<div class="err-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="date">Tanggal acara</label>
                    <input id="date" type="date" name="date" value="{{ old('date', $event->date) }}" class="input @error('date') is-invalid @enderror" required>
                    @error('date')<div class="err-msg">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="point">Poin</label>
                    <input id="point" type="number" step="0.5" min="1" name="point" value="{{ old('point', $event->point) }}" class="input @error('point') is-invalid @enderror" required>
                    @error('point')<div class="err-msg">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="field">
                <label for="category">Kategori</label>
                <select id="category" name="category" class="input @error('category') is-invalid @enderror" required>
                    <option value="akumulasi" {{ old('category', $event->category) === 'akumulasi' ? 'selected' : '' }}>Akumulasi</option>
                    <option value="tambahan" {{ old('category', $event->category) === 'tambahan' ? 'selected' : '' }}>Tambahan</option>
                </select>
                <small>Akumulasi = ikut menghitung target minimal 50% bulanan &middot; Tambahan = bonus poin</small>
                @error('category')<div class="err-msg">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="input @error('description') is-invalid @enderror" required>{{ old('description', strip_tags($event->description)) }}</textarea>
                @error('description')<div class="err-msg">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:18px">
                <a href="{{ route('event.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
@endsection
