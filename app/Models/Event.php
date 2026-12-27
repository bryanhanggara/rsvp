<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
      'name',
      'description',
      'date',
      'point',
      'priode',
      'category'
    ];

    public function rsvp()
    {
        return $this->hasMany(Rsvp::class, 'event_id');
    }

    public static function getCurrentPeriod()
    {
        $month = now()->month;
        $year = now()->year;

        if ($month >= 1 && $month <= 2) return "Januari - Februari $year";
        if ($month >= 3 && $month <= 4) return "Maret - April $year";
        if ($month >= 5 && $month <= 6) return "Mei - Juni $year";
        if ($month >= 7 && $month <= 8) return "Juli - Agustus $year";
        if ($month >= 9 && $month <= 10) return "September - Oktober $year";
        return "November - Desember $year";
    }

    public static function countEventsInCurrentPeriod()
    {
        $currentPeriod = self::getCurrentPeriod();

        return self::where('priode', $currentPeriod)->count();
    }

    public static function getPeriodForDate(string $dateString)
    {
        $timestamp = strtotime($dateString);
        $month = (int) date('n', $timestamp);
        $year = (int) date('Y', $timestamp);

        if ($month >= 1 && $month <= 2) return "Januari - Februari $year";
        if ($month >= 3 && $month <= 4) return "Maret - April $year";
        if ($month >= 5 && $month <= 6) return "Mei - Juni $year";
        if ($month >= 7 && $month <= 8) return "Juli - Agustus $year";
        if ($month >= 9 && $month <= 10) return "September - Oktober $year";
        return "November - Desember $year";
    }

    public static function getEventPointsByMonth($month = null, $year = null)
    {
        $query = self::query()
                ->where('category', 'akumulasi'); 

        // Filter berdasarkan bulan dan tahun event date, bukan tanggal event dibuat
        if ($month) {
            $query->whereMonth('date', $month);
        }
        if ($year) {
            $query->whereYear('date', $year);
        }

        $events = $query->orderByDesc('date')->get();
        if ($events->isEmpty()) {
            return null;
        }

        $grouped = $events->groupBy(fn ($e) => substr((string) $e->date, 0, 7))->sortKeysDesc()->first();
        $sampleDate = (string) $grouped->first()->date;
        $total = (float) $grouped->sum('point');

        return (object) [
            'bulan' => (int) substr($sampleDate, 5, 2),
            'tahun' => (int) substr($sampleDate, 0, 4),
            'total_point' => $total,
            'minimum_point' => $total * 0.5,
        ];
    }


}
