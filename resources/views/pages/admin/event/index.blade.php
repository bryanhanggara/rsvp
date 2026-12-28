@extends('layouts.app')

@section('title', 'Kelola Acara')

@section('main')
    <div class="page-head">
        <div>
            <h1>Kelola acara</h1>
            <p>{{ $events->count() }} acara ditampilkan</p>
        </div>
        <a href="{{ route('event.create') }}" class="btn btn-primary">
            <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Tambah acara
        </a>
    </div>

    <div class="panel">
        <div class="panel-head">
            <form method="GET" action="{{ route('event.index') }}" class="toolbar">
                <select name="priode" id="priode" class="input" onchange="this.form.submit()">
                    <option value="ALL" {{ $selectedPeriod === 'ALL' ? 'selected' : '' }}>Semua periode</option>
                    @foreach ($availablePeriods as $period)
                        <option value="{{ $period }}" {{ $period == $selectedPeriod ? 'selected' : '' }}>{{ $period }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama acara</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th class="r">Poin</th>
                        <th class="r">RSVP &amp; Status</th>
                        <th class="r">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $item)
                        @php
                            $pt = (float) $item->point == (int) $item->point ? (int) $item->point : $item->point;
                            $cat = $item->category === 'akumulasi' ? 'akumulasi' : 'tambahan';
                        @endphp
                        <tr>
                            <td>
                                <strong style="font-weight:600">{{ $item->name }}</strong><br>
                                <small class="muted">{{ $item->priode }}</small>
                            </td>
                            <td class="num secondary">{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}</td>
                            <td><span class="cat-pill cat-{{ $cat }}">{{ ucfirst($cat) }}</span></td>
                            <td class="r num">{{ $pt }}</td>
                            <td class="r num" style="white-space:nowrap">
                                <div style="display:inline-flex;flex-direction:column;align-items:flex-end;gap:4px">
                                    <span><strong>{{ $item->rsvp_count }}</strong> <small class="muted">masuk</small></span>
                                    @if ($item->pending_rsvp_count > 0)
                                        <span class="status st-PENDING"><span class="dot"></span>{{ $item->pending_rsvp_count }} belum dicek</span>
                                    @elseif ($item->rsvp_count > 0)
                                        <span class="status st-APPROVED"><span class="dot"></span>Semua dicek</span>
                                    @else
                                        <small class="muted">Belum ada</small>
                                    @endif
                                </div>
                            </td>
                            <td class="r">
                                <div style="display:inline-flex;gap:6px">
                                    <a href="{{ route('event.show', $item->id) }}" class="btn btn-ghost btn-sm">Detail</a>
                                    <a href="{{ route('event.edit', $item->id) }}" class="btn btn-ghost btn-icon" title="Edit" aria-label="Edit">
                                        <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M4.5 19.5h4l10-10-4-4-10 10zM13 7l4 4"/></svg>
                                    </a>
                                    <form id="del-ev-{{ $item->id }}" action="{{ route('event.destroy', $item->id) }}" method="POST" style="display:none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" class="btn btn-danger-ghost btn-icon" title="Hapus" aria-label="Hapus" onclick="openConfirmForm('del-ev-{{ $item->id }}', 'Hapus acara', 'Hapus {{ addslashes($item->name) }} beserta seluruh RSVP terkait?', 'Hapus')">
                                        <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M4.5 7h15M9 7V4.5h6V7M6.5 7l1 12.5a1 1 0 0 0 1 1h7a1 1 0 0 0 1-1l1-12.5"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada acara pada periode ini</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($events as $item)
                @php
                    $cat = $item->category === 'akumulasi' ? 'akumulasi' : 'tambahan';
                @endphp
                <div class="m-card">
                    <div class="m-card-top">
                        <div>
                            <strong style="font-size:14px">{{ $item->name }}</strong><br>
                            <small class="muted">{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }} &middot; {{ $item->rsvp_count }} masuk{{ $item->pending_rsvp_count > 0 ? ' · ' . $item->pending_rsvp_count . ' belum dicek' : ($item->rsvp_count > 0 ? ' · Semua dicek' : '') }}</small>
                        </div>
                        <span class="cat-pill cat-{{ $cat }}">{{ ucfirst($cat) }}</span>
                    </div>
                    <div class="m-card-actions">
                        <a href="{{ route('event.show', $item->id) }}" class="btn btn-subtle btn-sm">Verifikasi</a>
                        <a href="{{ route('event.edit', $item->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <button type="button" class="btn btn-danger-ghost btn-sm" onclick="openConfirmForm('del-ev-{{ $item->id }}', 'Hapus acara', 'Hapus {{ addslashes($item->name) }} beserta seluruh RSVP terkait?', 'Hapus')">Hapus</button>
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada acara pada periode ini</span></div>
            @endforelse
        </div>
    </div>
@endsection
