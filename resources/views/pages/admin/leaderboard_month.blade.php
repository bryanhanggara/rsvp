@extends('layouts.app')

@section('title', 'Leaderboard Bulanan')

@section('main')
    @php
        $monthsId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    @endphp

    <div class="page-head">
        <div>
            <h1>Leaderboard bulanan</h1>
            <p>{{ $monthsId[(int)$month] ?? '' }} {{ $year }}</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="pills" style="margin:0">
                <a href="{{ route('ranking.index') }}" class="pill">Per periode</a>
                <a href="{{ route('admin.leaderboard.month') }}" class="pill active">Per bulan</a>
            </div>
            <form method="GET" action="{{ route('admin.leaderboard.month') }}" class="toolbar">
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
                        <th>Rank</th>
                        <th>Nama</th>
                        <th>Detail event</th>
                        <th class="r">Total poin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ranking as $index => $user)
                        @php
                            $pt = (float) $user->total_points;
                            $ptFmt = $pt == (int) $pt ? (int) $pt : $pt;
                            $init = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr>
                            <td class="num muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="person">
                                    <span class="avatar">{{ $init }}</span>
                                    <div><strong>{{ $user->name }}</strong><small>{{ $user->departement ?: '-' }}</small></div>
                                </div>
                            </td>
                            <td>
                                <ul class="detail-list">
                                    @foreach ($user->rsvp as $r)
                                        <li><span>{{ $r->event->name ?? '-' }}</span><span class="muted num">{{ $r->event->point ?? 0 }} pts</span></li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="r"><span class="pts {{ $pt > 0 ? 'pts-pos' : '' }}">{{ $ptFmt }} pts</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada data bulan ini</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($ranking as $index => $user)
                @php
                    $pt = (float) $user->total_points;
                    $ptFmt = $pt == (int) $pt ? (int) $pt : $pt;
                    $init = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                @endphp
                <div class="m-card">
                    <div class="m-card-row">
                        <div class="person">
                            <span class="avatar">{{ $init }}</span>
                            <div><strong>#{{ $index + 1 }} {{ $user->name }}</strong><small>{{ $user->rsvp->count() }} acara</small></div>
                        </div>
                        <span class="pts {{ $pt > 0 ? 'pts-pos' : '' }}">{{ $ptFmt }} pts</span>
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada data bulan ini</span></div>
            @endforelse
        </div>
    </div>
@endsection
