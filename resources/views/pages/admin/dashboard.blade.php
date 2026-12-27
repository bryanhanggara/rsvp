@extends('layouts.app')

@section('title', 'Beranda Admin')

@section('main')
    <div class="hero-strip">
        <svg class="orn orn-spin" style="width:160px;height:160px;right:-40px;bottom:-58px;opacity:.14" aria-hidden="true"><use href="#ast-ice"/></svg>
        <svg class="orn hero-sky" aria-hidden="true">
            <use class="sky-light-art" href="#sky-sun-cloud"/>
            <use class="sky-dark-art" href="#sky-moon-cloud"/>
        </svg>
        <div>
            <span class="hero-chip"><span class="dot"></span>Panel internal</span>
            <h1>Beranda admin</h1>
            <p>{{ $currentPeriod }} &middot; {{ $pendingCount }} bukti menunggu verifikasi</p>
        </div>
        <a href="{{ route('event.create') }}" class="btn hero-cta">
            <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Tambah acara
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat">
            <div><div class="stat-label">Total beswan</div><div class="stat-val">{{ $users_count }}</div><div class="stat-note">Akun aktif</div></div>
            <span class="ico-badge ib-cyan"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20.5v-1.8a3.7 3.7 0 0 0-3.7-3.7H6.7A3.7 3.7 0 0 0 3 18.7v1.8"/><circle cx="9.5" cy="7.5" r="3.5"/><path d="M21 20.5v-1.8a3.6 3.6 0 0 0-2.7-3.5M15.8 4.2a3.5 3.5 0 0 1 0 6.6"/></svg></span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Total acara</div><div class="stat-val">{{ $events_count }}</div><div class="stat-note">{{ $totalEvents }} periode ini</div></div>
            <span class="ico-badge ib-navy"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17"/></svg></span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Terverifikasi</div><div class="stat-val">{{ $approvedCount }}</div><div class="stat-note pos">Hadir &amp; Half-Time</div></div>
            <span class="ico-badge ib-ok"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="12" cy="12" r="8.5"/><path d="m8.3 12.2 2.6 2.6 4.9-5.1"/></svg></span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Menunggu cek</div><div class="stat-val">{{ $pendingCount }}</div><div class="stat-note {{ $pendingCount > 0 ? 'warn' : 'pos' }}">{{ $pendingCount > 0 ? 'Perlu ditinjau' : 'Semua beres' }}</div></div>
            <span class="ico-badge ib-gold"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5 19 6.5v5.5c0 4.2-2.8 7.5-7 8.8-4.2-1.3-7-4.6-7-8.8V6.5z"/><path d="m9.2 12.2 2 2 3.8-4"/></svg></span>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17"/></svg>
                Acara terbaru
            </h3>
            <a href="{{ route('event.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
        </div>

        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Acara</th>
                        <th>Tanggal</th>
                        <th class="r">Poin</th>
                        <th>Status</th>
                        <th class="r">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentEvents as $ev)
                        @php $pt = (float) $ev->point == (int) $ev->point ? (int) $ev->point : $ev->point; @endphp
                        <tr>
                            <td><strong style="font-weight:600">{{ $ev->name }}</strong><br><small class="muted">{{ $ev->priode }}</small></td>
                            <td class="num secondary">{{ \Carbon\Carbon::parse($ev->date)->translatedFormat('d M Y') }}</td>
                            <td class="r"><span class="pts">+{{ $pt }} pts</span></td>
                            <td>
                                @if ($ev->pending_rsvp_count > 0)
                                    <span class="status st-PENDING"><span class="dot"></span>{{ $ev->pending_rsvp_count }} menunggu</span>
                                @else
                                    <span class="status st-APPROVED"><span class="dot"></span>Selesai</span>
                                @endif
                            </td>
                            <td class="r"><a href="{{ route('event.show', $ev->id) }}" class="btn btn-ghost btn-sm">Verifikasi</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada acara</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($recentEvents as $ev)
                @php $pt = (float) $ev->point == (int) $ev->point ? (int) $ev->point : $ev->point; @endphp
                <div class="m-card">
                    <div class="m-card-top">
                        <div><strong style="font-size:14px">{{ $ev->name }}</strong><br><small class="muted">{{ \Carbon\Carbon::parse($ev->date)->translatedFormat('d M Y') }}</small></div>
                        <span class="pts">+{{ $pt }} pts</span>
                    </div>
                    <div class="m-card-row">
                        @if ($ev->pending_rsvp_count > 0)
                            <span class="status st-PENDING"><span class="dot"></span>{{ $ev->pending_rsvp_count }} menunggu</span>
                        @else
                            <span class="status st-APPROVED"><span class="dot"></span>Selesai</span>
                        @endif
                        <a href="{{ route('event.show', $ev->id) }}" class="btn btn-subtle btn-sm">Verifikasi</a>
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada acara</span></div>
            @endforelse
        </div>
    </div>

    <div class="dash-grid">
        <div class="panel panel-deco" style="margin-bottom:0">
            <svg class="orn" style="width:96px;height:96px;right:-24px;top:-28px;opacity:.12" aria-hidden="true"><use href="#m-bolt"/></svg>
            <div class="panel-head">
                <div>
                    <h3>Partisipasi per acara</h3>
                    <p>Hadir terverifikasi dibanding menunggu cek</p>
                </div>
                <div class="chart-legend">
                    <span><i class="legend-sw" style="background:var(--accent)"></i>Hadir</span>
                    <span><i class="legend-sw" style="background:var(--gold)"></i>Menunggu</span>
                </div>
            </div>
            <div class="chart-wrap" id="admin-event-chart"></div>
        </div>

        <div class="panel" style="margin-bottom:0">
            <div class="panel-head">
                <div>
                    <h3>Antrean verifikasi</h3>
                    <p>Ketuk untuk langsung meninjau</p>
                </div>
            </div>
            <div class="list-stack" data-see-more="5" data-see-more-mobile="5" data-see-more-step="8" data-see-more-label="antrean">
                @forelse ($pendingRsvps as $r)
                    <div class="list-row">
                        <div class="list-top">
                            <div style="min-width:0">
                                <strong>{{ $r->user->name ?? '-' }}</strong><br>
                                <small class="muted" style="font-size:12px">{{ $r->event->name ?? '-' }}</small>
                            </div>
                            <a href="{{ route('event.show', $r->event_id) }}" class="btn btn-subtle btn-sm">Tinjau</a>
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg>
                        <span>Tidak ada antrean menunggu</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@php
    $chartPayload = $chartEvents->map(fn($ev) => [
        'label' => \Illuminate\Support\Str::words($ev->name, 2, ''),
        'approved' => (int) $ev->approved_count,
        'pending' => (int) $ev->pending_count,
    ])->values();
@endphp
<script>
(function () {
    const events = @json($chartPayload);
    const maxUsers = {{ max(4, (int) $users_count) }};
    function drawChart() {
        const el = document.getElementById('admin-event-chart');
        if (!el) return;
        if (!events.length) {
            el.innerHTML = '<div class="empty"><span>Belum ada data acara</span></div>';
            return;
        }
        const dark = document.documentElement.dataset.theme === 'dark';
        const cGrid = dark ? 'rgba(148,163,184,.16)' : 'rgba(7,36,153,.09)';
        const cAxis = dark ? '#8FA1BE' : '#6474A1';
        const cTrack = dark ? '#18233C' : '#EDF3FC';
        const cApp = dark ? '#60A5FA' : '#072499';
        const cPend = dark ? '#FBBF24' : '#F9B24E';
        const maxVal = Math.max(maxUsers, ...events.map(e => e.approved + e.pending), 4);
        const W = 520, H = 200, padL = 32, padR = 10, padT = 16, padB = 30;
        const plotW = W - padL - padR, plotH = H - padT - padB;
        const step = plotW / events.length, barW = Math.min(42, step * 0.52);
        const grid = [0, .5, 1].map(t => {
            const y = padT + plotH * (1 - t);
            return '<line x1="' + padL + '" x2="' + (W - padR) + '" y1="' + y + '" y2="' + y + '" stroke="' + cGrid + '"' + (t === 0 ? '' : ' stroke-dasharray="3 3"') + '/>'
                + '<text x="' + (padL - 8) + '" y="' + (y + 4) + '" text-anchor="end" font-size="11" fill="' + cAxis + '">' + Math.round(maxVal * t) + '</text>';
        }).join('');
        const bars = events.map((ev, i) => {
            const x = padL + step * i + (step - barW) / 2;
            const hApp = (ev.approved / maxVal) * plotH;
            const hPend = (ev.pending / maxVal) * plotH;
            const yApp = padT + plotH - hApp;
            const yPend = yApp - hPend;
            const safeLbl = String(ev.label).replace(/[<>&]/g, '');
            return '<rect x="' + x + '" y="' + padT + '" width="' + barW + '" height="' + plotH + '" rx="7" fill="' + cTrack + '"/>'
                + (hApp > 0 ? '<rect x="' + x + '" y="' + yApp + '" width="' + barW + '" height="' + hApp + '" rx="7" fill="' + cApp + '"/>' : '')
                + (hPend > 0 ? '<rect x="' + x + '" y="' + yPend + '" width="' + barW + '" height="' + hPend + '" rx="5" fill="' + cPend + '"/>' : '')
                + '<text x="' + (x + barW / 2) + '" y="' + (H - 9) + '" text-anchor="middle" font-size="11" fill="' + cAxis + '">' + safeLbl + '</text>';
        }).join('');
        el.innerHTML = '<svg class="chart-svg" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Grafik partisipasi RSVP per acara">' + grid + bars + '</svg>';
    }
    drawChart();
    window.addEventListener('rsvp-theme-change', drawChart);
})();
</script>
@endpush
