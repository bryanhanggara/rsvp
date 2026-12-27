<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AkumulasiController extends Controller
{
    public function totalPointEventPerBulan()
    {
        // Menghitung total point dari event per bulan
        $pointsPerMonth = Event::where('category', 'akumulasi')
            ->orderByDesc('date')
            ->get()
            ->groupBy(fn ($e) => substr((string) $e->date, 0, 7))
            ->sortKeysDesc()
            ->map(function ($group) {
                $sampleDate = (string) $group->first()->date;
                $total = (float) $group->sum('point');
                return (object) [
                    'bulan' => (int) substr($sampleDate, 5, 2),
                    'tahun' => (int) substr($sampleDate, 0, 4),
                    'total_point' => $total,
                    'minimum_point' => $total * 0.5,
                ];
            })
            ->values();

        // Nama bulan untuk ditampilkan di view
        $month = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('pages.admin.event.accumulation', compact('pointsPerMonth', 'month'));
    }
}
