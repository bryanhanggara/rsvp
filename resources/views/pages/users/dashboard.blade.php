@extends('pages.users.layouts.app')

@section('title', 'Beranda')

@section('main')
    @php
        $u = Auth::user();
        $pct = $currentPeriodMaxPoints > 0 ? min(100, (int) round(($currentPeriodPoints / $currentPeriodMaxPoints) * 100)) : 0;
        $statusLabels = [
            'PENDING' => 'Menunggu',
            'APPROVED' => 'Diterima',
            'HALF_TIME' => 'Half-Time',
            'ABSENT' => 'Izin Tidak Hadir',
            'REJECTED' => 'Ditolak',
        ];
        $monthsId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    @endphp

    <div class="hero-strip">
        <svg class="orn orn-spin" style="width:160px;height:160px;right:-40px;bottom:-58px;opacity:.14" aria-hidden="true"><use href="#ast-ice"/></svg>
        <svg class="orn hero-sky" aria-hidden="true">
            <use class="sky-light-art" href="#sky-sun-cloud"/>
            <use class="sky-dark-art" href="#sky-moon-cloud"/>
        </svg>
        <div>
            <span class="hero-chip"><span class="dot"></span>Periode aktif</span>
            <h1>{{ $currentPeriod }}</h1>
            <p>{{ $u->name }} &middot; {{ $u->departement ?: 'Beswan PKSE UNSRI' }}</p>
        </div>
        <button type="button" class="btn hero-cta" onclick="openGuideModal()">
            <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 11.2v4.3M12 8.2h.01"/></svg>
            Cara absen
        </button>
    </div>

    <div class="stats-grid cols-2">
        <div class="stat">
            <div style="flex:1;min-width:0">
                <div class="stat-label">Poin periode ini</div>
                <div class="stat-val">{{ (float) $currentPeriodPoints == (int) $currentPeriodPoints ? (int) $currentPeriodPoints : $currentPeriodPoints }}</div>
                <div class="stat-mini-bar"><i style="width:{{ $pct }}%"></i></div>
                <div class="stat-note {{ $pct >= 50 ? 'pos' : '' }}">{{ $pct }}% dari {{ (float) $currentPeriodMaxPoints == (int) $currentPeriodMaxPoints ? (int) $currentPeriodMaxPoints : $currentPeriodMaxPoints }} pts</div>
            </div>
            <span class="ico-badge ib-gold">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M14.7 9.4a2.8 2.8 0 0 0-2.7-1.4c-1.5 0-2.7.8-2.7 1.9 0 2.1 5.4 1.2 5.4 3.7 0 1.2-1.2 2-2.7 2a3 3 0 0 1-2.9-1.5M12 6.4v11.2"/></svg>
            </span>
        </div>
        <div class="stat">
            <div style="flex:1;min-width:0">
                <div class="stat-label">Kehadiran &amp; total</div>
                <div class="stat-val">{{ $currentPeriodRsvpCount }} <span style="font-size:13px;font-weight:500;color:var(--text-3)">acara</span></div>
                <div class="stat-note">{{ $pendingCount > 0 ? $pendingCount . ' menunggu' : 'Terkonfirmasi' }} &middot; Total {{ (float) $totalPointsAll == (int) $totalPointsAll ? (int) $totalPointsAll : $totalPointsAll }} pts</div>
            </div>
            <span class="ico-badge ib-cyan">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17M8.8 14.8l2.2 2.2 4.3-4.3"/></svg>
            </span>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17"/></svg>
                    Daftar acara
                </h3>
                <p>Pilih acara untuk mengirim atau cek bukti absen</p>
            </div>
            <form method="GET" action="{{ route('dashboard.user') }}" class="toolbar">
                <select name="month" class="input" aria-label="Filter bulan" onchange="this.form.submit()">
                    <option value="">Semua bulan</option>
                    @foreach ($monthsId as $num => $name)
                        <option value="{{ $num }}" {{ (string) $month === (string) $num ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                <select name="year" class="input" aria-label="Filter tahun" onchange="this.form.submit()">
                    <option value="">Semua tahun</option>
                    @foreach ($availableYears as $y)
                        <option value="{{ $y }}" {{ (string) $year === (string) $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if ($events->isEmpty())
            <div class="empty">
                <svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg>
                <span>Belum ada acara pada filter bulan dan tahun ini</span>
            </div>
        @else
            <div class="events-grid" data-see-more="6" data-see-more-mobile="4" data-see-more-step="6" data-see-more-label="acara">
                @foreach ($events as $item)
                    @php
                        $rsvp = $userRsvpsByEvent->get($item->id);
                        $st = $rsvp ? $rsvp->status : 'NONE';
                        $stLabel = $rsvp ? ($statusLabels[$st] ?? $st) : 'Belum absen';
                        $ptVal = (float) $item->point == (int) $item->point ? (int) $item->point : $item->point;
                    @endphp
                    <a href="{{ route('show.acara', $item->id) }}" class="ev-card">
                        <div class="ev-top">
                            <div class="ev-badges">
                                <span class="status st-{{ $st }}"><span class="dot"></span>{{ $stLabel }}</span>
                            </div>
                            <span class="pts">+{{ $ptVal }} pts</span>
                        </div>
                        <h4>{{ $item->name }}</h4>
                        <p class="ev-desc">{{ strip_tags($item->description) }}</p>
                        <div class="ev-meta">
                            <span>
                                <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17"/></svg>
                                {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}
                            </span>
                            <span style="color:var(--accent);font-weight:600">
                                {{ $rsvp ? 'Lihat bukti' : 'Absen sekarang' }}
                                <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="dash-grid">
        <div class="panel panel-deco" style="margin-bottom:0">
            <svg class="orn" style="width:96px;height:96px;right:-24px;top:-28px;opacity:.12" aria-hidden="true"><use href="#m-bolt"/></svg>
            <div class="panel-head">
                <div>
                    <h3>Tren poin per periode</h3>
                    <p>Total poin terverifikasi tahun {{ $displayYear }}</p>
                </div>
                <div class="chart-legend">
                    <span><i class="legend-sw" style="background:var(--accent)"></i>Aktif</span>
                    <span><i class="legend-sw" style="background:var(--sky)"></i>Sebelumnya</span>
                </div>
            </div>
            <div class="chart-wrap" id="user-period-chart"></div>
        </div>

        <div class="panel" style="margin-bottom:0">
            <div class="panel-head">
                <div>
                    <h3>Progres periode aktif</h3>
                    <p>Status tiap acara periode ini</p>
                </div>
            </div>
            <div class="list-stack" data-see-more="5" data-see-more-mobile="5" data-see-more-step="8" data-see-more-label="progres">
                @forelse ($currentPeriodEvents as $ev)
                    @php
                        $r = $userRsvpsByEvent->get($ev->id);
                        $got = $r ? ($r->status === 'APPROVED' ? (float) $ev->point : ($r->status === 'HALF_TIME' ? (float) $ev->point / 2 : 0)) : 0;
                        $p = $ev->point > 0 ? min(100, (int) round(($got / $ev->point) * 100)) : 0;
                        $evPt = (float) $ev->point == (int) $ev->point ? (int) $ev->point : $ev->point;
                        $gotFmt = $got == (int) $got ? (int) $got : $got;
                    @endphp
                    <div class="list-row">
                        <div class="list-top">
                            <strong>{{ $ev->name }}</strong>
                            <span>{{ $r && $r->status === 'PENDING' ? 'Menunggu' : $gotFmt . '/' . $evPt . ' pts' }}</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill {{ $r && $r->status === 'PENDING' ? 'muted' : '' }}" style="width:{{ $r && $r->status === 'PENDING' ? 100 : $p }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg>
                        <span>Belum ada acara periode ini</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const data = @json($periodChartData);
    function drawChart() {
        const el = document.getElementById('user-period-chart');
        if (!el) return;
        const dark = document.documentElement.dataset.theme === 'dark';
        const cGrid = dark ? 'rgba(148,163,184,.16)' : 'rgba(7,36,153,.09)';
        const cAxis = dark ? '#8FA1BE' : '#6474A1';
        const cCur = dark ? '#60A5FA' : '#072499';
        const cPrev = dark ? '#1E3A5F' : '#B8E8FF';
        const cTxtCur = dark ? '#F1F5F9' : '#0E1B4D';
        const cTxtPrev = dark ? '#CBD5E1' : '#3D4C7A';
        const maxVal = Math.max(40, ...data.map(d => d.points));
        const W = 520, H = 200, padL = 34, padR = 10, padT = 20, padB = 30;
        const plotW = W - padL - padR, plotH = H - padT - padB;
        const step = plotW / data.length, barW = Math.min(38, step * 0.56);
        const grid = [0, .25, .5, .75, 1].map(t => {
            const y = padT + plotH * (1 - t);
            return '<line x1="' + padL + '" x2="' + (W - padR) + '" y1="' + y + '" y2="' + y + '" stroke="' + cGrid + '"' + (t === 0 ? '' : ' stroke-dasharray="3 3"') + '/>'
                + '<text x="' + (padL - 8) + '" y="' + (y + 4) + '" text-anchor="end" font-size="11" fill="' + cAxis + '">' + Math.round(maxVal * t) + '</text>';
        }).join('');
        const bars = data.map((d, i) => {
            const x = padL + step * i + (step - barW) / 2;
            const h = Math.max(d.points > 0 ? 4 : 0, (d.points / maxVal) * plotH);
            const y = padT + plotH - h;
            return '<rect x="' + x + '" y="' + y + '" width="' + barW + '" height="' + h + '" rx="7" fill="' + (d.isCurrent ? cCur : cPrev) + '"/>'
                + '<text x="' + (x + barW / 2) + '" y="' + (H - 9) + '" text-anchor="middle" font-size="11" fill="' + (d.isCurrent ? cTxtCur : cAxis) + '">' + d.label + '</text>'
                + (d.points > 0 ? '<text x="' + (x + barW / 2) + '" y="' + (y - 6) + '" text-anchor="middle" font-size="11" font-weight="600" fill="' + (d.isCurrent ? cCur : cTxtPrev) + '">' + d.points + '</text>' : '');
        }).join('');
        el.innerHTML = '<svg class="chart-svg" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Grafik poin per periode">' + grid + bars + '</svg>';
    }
    drawChart();
    window.addEventListener('rsvp-theme-change', drawChart);
})();
</script>
@endpush
