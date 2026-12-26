@extends('layouts.app')

@section('title', 'Akumulasi Poin')

@section('main')
    <div class="page-head">
        <div>
            <h1>Akumulasi poin per bulan</h1>
            <p>Standar minimum dihitung 50% dari total acara berkategori Akumulasi</p>
        </div>
    </div>

    <div class="panel">
        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th class="r">Total poin</th>
                        <th class="r">Standar minimum (50%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pointsPerMonth as $point)
                        <tr>
                            <td><strong style="font-weight:600">{{ $month[$point->bulan] ?? $point->bulan }}</strong></td>
                            <td class="num secondary">{{ $point->tahun }}</td>
                            <td class="r"><span class="pts">{{ $point->total_point }} pts</span></td>
                            <td class="r"><span class="pts pts-pos">{{ $point->minimum_point }} pts</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada acara berkategori Akumulasi</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($pointsPerMonth as $point)
                <div class="m-card">
                    <div class="m-card-row">
                        <strong>{{ $month[$point->bulan] ?? $point->bulan }} {{ $point->tahun }}</strong>
                        <span class="pts pts-pos">Min. {{ $point->minimum_point }} pts</span>
                    </div>
                    <div class="m-card-row">
                        <span class="muted">Total acara akumulasi</span>
                        <span class="num">{{ $point->total_point }} pts</span>
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada acara berkategori Akumulasi</span></div>
            @endforelse
        </div>
    </div>
@endsection
