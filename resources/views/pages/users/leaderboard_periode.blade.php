@extends('pages.users.layouts.app')

@section('title', 'Peringkat Periode')

@section('main')
    <div class="page-head">
        <div>
            <h1>Peringkat</h1>
            <p>{{ $selectedPeriod }}</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="pills" style="margin:0">
                <a href="{{ route('user.leaderboard.periode') }}" class="pill active">Per periode</a>
                <a href="{{ route('user.leaderboard.month') }}" class="pill">Per bulan</a>
            </div>
            <form method="GET" action="{{ route('user.leaderboard.periode') }}" class="toolbar">
                <select name="periode" class="input" onchange="this.form.submit()">
                    @foreach ($availablePeriods as $period)
                        <option value="{{ $period }}" {{ $selectedPeriod == $period ? 'selected' : '' }}>{{ $period }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if ($ranking->isNotEmpty())
            <div class="podium">
                @foreach ($ranking->take(3) as $i => $user)
                    @php $pt = (float) $user->total_points == (int) $user->total_points ? (int) $user->total_points : $user->total_points; @endphp
                    <div class="pod rank-{{ $i + 1 }}">
                        @if ($i === 0)
                            <svg class="orn orn-spin" style="width:42px;height:42px;right:12px;bottom:12px;opacity:.88;animation-duration:28s" aria-hidden="true"><use href="#m-spark"/></svg>
                        @elseif ($i === 1)
                            <svg class="orn orn-sub" style="width:44px;height:44px;right:10px;bottom:8px" aria-hidden="true"><use href="#m-bolt"/></svg>
                        @else
                            <svg class="orn orn-sub" style="width:44px;height:44px;right:10px;bottom:8px" aria-hidden="true"><use href="#m-flower"/></svg>
                        @endif
                        <div class="pod-head"><span>Peringkat {{ $i + 1 }}</span><span>{{ $user->rsvp->count() }} acara</span></div>
                        <strong>{{ $user->name }}</strong>
                        <small>{{ $user->departement ?: 'Beswan' }}</small>
                        <div class="pod-pts">{{ $pt }} pts</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Nama</th>
                        <th>Departemen</th>
                        <th class="r">Hadir</th>
                        <th class="r">Total poin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ranking as $index => $user)
                        @php
                            $pt = (float) $user->total_points == (int) $user->total_points ? (int) $user->total_points : $user->total_points;
                            $init = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr class="{{ $user->id === Auth::id() ? 'me-row' : '' }}">
                            <td class="num muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="person">
                                    <span class="avatar">{{ $init }}</span>
                                    <div><strong>{{ $user->name }} @if($user->id === Auth::id())<span class="muted">(Anda)</span>@endif</strong></div>
                                </div>
                            </td>
                            <td class="secondary">{{ $user->departement ?: '-' }}</td>
                            <td class="r num secondary">{{ $user->rsvp->count() }}</td>
                            <td class="r"><span class="pts {{ $pt > 0 ? 'pts-pos' : '' }}">{{ $pt }} pts</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada data</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($ranking as $index => $user)
                @php
                    $pt = (float) $user->total_points == (int) $user->total_points ? (int) $user->total_points : $user->total_points;
                    $init = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                @endphp
                <div class="m-card {{ $user->id === Auth::id() ? 'me-row' : '' }}">
                    <div class="m-card-row">
                        <div class="person">
                            <span class="avatar">{{ $init }}</span>
                            <div><strong>#{{ $index + 1 }} {{ $user->name }}</strong><small>{{ $user->departement ?: 'Beswan' }} &middot; {{ $user->rsvp->count() }} acara</small></div>
                        </div>
                        <span class="pts {{ $pt > 0 ? 'pts-pos' : '' }}">{{ $pt }} pts</span>
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada data</span></div>
            @endforelse
        </div>
    </div>
@endsection
