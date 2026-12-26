@extends('layouts.app')

@section('title', 'Poin & Ekspor')

@section('main')
    @php
        $monthsId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $minPt = $eventPoints->minimum_point ?? 0;
    @endphp

    <div class="page-head">
        <div>
            <h1>Poin beswan per bulan</h1>
            <p>{{ $monthsId[(int)$month] ?? '' }} {{ $year }} &middot; Minimum poin: {{ $minPt }} pts</p>
        </div>
        <a href="{{ route('admin.exportPoints', ['month' => $month, 'year' => $year]) }}" class="btn btn-primary">
            <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M12 4.5V15M8 11l4 4 4-4M4.5 15.5v3a1.5 1.5 0 0 0 1.5 1.5h12a1.5 1.5 0 0 0 1.5-1.5v-3"/></svg>
            Export XLSX
        </a>
    </div>

    <div class="panel">
        <div class="panel-head">
            <form method="GET" action="{{ route('admin.pointsByMonth') }}" class="toolbar">
                <select name="month" class="input" onchange="this.form.submit()">
                    @foreach ($monthsId as $i => $mName)
                        <option value="{{ $i }}" {{ (int)$month === $i ? 'selected' : '' }}>{{ $mName }}</option>
                    @endforeach
                </select>
                <select name="year" class="input" onchange="this.form.submit()">
                    @for ($y = (int) date('Y'); $y >= (int) date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ (int)$year === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>

        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Beswan</th>
                        <th class="r">Total poin</th>
                        <th class="r">Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($userPoints as $point)
                        @php
                            $isBelow = $point->total_points < $minPt;
                            $uName = $point->user->name ?? '-';
                            $init = collect(explode(' ', trim($uName)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr>
                            <td><div class="person"><span class="avatar">{{ $init }}</span><strong>{{ $uName }}</strong></div></td>
                            <td class="r"><span class="pts {{ $isBelow ? 'pts-neg' : 'pts-pos' }}">{{ $point->total_points }} pts</span></td>
                            <td class="r num secondary">{{ $minPt }} pts</td>
                            <td>
                                @if ($isBelow)
                                    <span class="status st-REJECTED"><span class="dot"></span>Kurang</span>
                                @else
                                    <span class="status st-APPROVED"><span class="dot"></span>Cukup</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada data poin bulan ini</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($userPoints as $point)
                @php
                    $isBelow = $point->total_points < $minPt;
                    $uName = $point->user->name ?? '-';
                    $init = collect(explode(' ', trim($uName)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                @endphp
                <div class="m-card">
                    <div class="m-card-row">
                        <div class="person"><span class="avatar">{{ $init }}</span><div><strong>{{ $uName }}</strong><small>Min. {{ $minPt }} pts</small></div></div>
                        <span class="pts {{ $isBelow ? 'pts-neg' : 'pts-pos' }}">{{ $point->total_points }} pts</span>
                    </div>
                    <div class="m-card-row">
                        <span class="muted">Status</span>
                        @if ($isBelow)
                            <span class="status st-REJECTED"><span class="dot"></span>Kurang</span>
                        @else
                            <span class="status st-APPROVED"><span class="dot"></span>Cukup</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada data poin bulan ini</span></div>
            @endforelse
        </div>
    </div>
@endsection
