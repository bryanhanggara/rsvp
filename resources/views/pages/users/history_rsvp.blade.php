@extends('pages.users.layouts.app')

@section('title', 'Riwayat Absen')

@section('main')
    @php
        $statusLabels = [
            'PENDING' => 'Menunggu',
            'APPROVED' => 'Diterima',
            'HALF_TIME' => 'Half-Time',
            'ABSENT' => 'Izin Tidak Hadir',
            'REJECTED' => 'Ditolak',
        ];
    @endphp

    <div class="page-head">
        <div>
            <h1>Riwayat absen</h1>
            <p>Semua kehadiran yang pernah kamu kirim</p>
        </div>
    </div>

    @forelse ($rsvps as $periode => $events)
        @php
            $sum = $events->sum(function ($r) {
                if ($r->status === 'APPROVED') return (float) ($r->event->point ?? 0);
                if ($r->status === 'HALF_TIME') return (float) ($r->event->point ?? 0) / 2;
                return 0;
            });
            $sumFmt = $sum == (int) $sum ? (int) $sum : $sum;
            $meta = $events->count() > 1 ? $events->count() . ' acara · Total ' . $sumFmt . ' pts' : $events->count() . ' acara';
        @endphp
        <div class="panel">
            <div class="panel-head">
                <h3>
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v4.8l3.2 1.8"/></svg>
                    {{ $periode }}
                </h3>
                <span class="muted num" style="font-size:12.5px;font-weight:500">{{ $meta }}</span>
            </div>

            <div class="d-table table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Acara</th>
                            <th>Tanggal kirim</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th class="r">Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $rsvp)
                            @php
                                $pt = $rsvp->status === 'APPROVED' ? (float) ($rsvp->event->point ?? 0) : ($rsvp->status === 'HALF_TIME' ? (float) ($rsvp->event->point ?? 0) / 2 : 0);
                                $ptFmt = $pt == (int) $pt ? (int) $pt : $pt;
                            @endphp
                            <tr>
                                <td class="num muted">{{ $loop->iteration }}</td>
                                <td>
                                    <strong style="font-weight:600">{{ $rsvp->event->name }}</strong><br>
                                    <small class="muted">Acara {{ \Carbon\Carbon::parse($rsvp->event->date)->translatedFormat('d M Y') }}</small>
                                </td>
                                <td class="num secondary">{{ $rsvp->created_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    <img class="thumb" loading="lazy" src="{{ asset('storage/' . $rsvp->image) }}" alt="Bukti" onclick="openLightbox('{{ asset('storage/' . $rsvp->image) }}', '{{ addslashes($rsvp->event->name) }}')">
                                </td>
                                <td><span class="status st-{{ $rsvp->status }}"><span class="dot"></span>{{ $statusLabels[$rsvp->status] ?? $rsvp->status }}</span></td>
                                <td class="r"><span class="pts {{ $pt > 0 ? 'pts-pos' : '' }}">+{{ $ptFmt }} pts</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="m-cards">
                @foreach ($events as $rsvp)
                    @php
                        $pt = $rsvp->status === 'APPROVED' ? (float) ($rsvp->event->point ?? 0) : ($rsvp->status === 'HALF_TIME' ? (float) ($rsvp->event->point ?? 0) / 2 : 0);
                        $ptFmt = $pt == (int) $pt ? (int) $pt : $pt;
                    @endphp
                    <div class="m-card">
                        <div class="m-card-top">
                            <div>
                                <strong style="font-size:14px">{{ $rsvp->event->name }}</strong><br>
                                <small class="muted">{{ \Carbon\Carbon::parse($rsvp->event->date)->translatedFormat('d M Y') }}</small>
                            </div>
                            <img class="thumb" loading="lazy" src="{{ asset('storage/' . $rsvp->image) }}" alt="Bukti" onclick="openLightbox('{{ asset('storage/' . $rsvp->image) }}', '{{ addslashes($rsvp->event->name) }}')">
                        </div>
                        <div class="m-card-row">
                            <span class="status st-{{ $rsvp->status }}"><span class="dot"></span>{{ $statusLabels[$rsvp->status] ?? $rsvp->status }}</span>
                            <span class="pts {{ $pt > 0 ? 'pts-pos' : '' }}">+{{ $ptFmt }} pts</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="panel">
            <div class="empty">
                <svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg>
                <span>Belum ada riwayat absen</span>
            </div>
        </div>
    @endforelse
@endsection
