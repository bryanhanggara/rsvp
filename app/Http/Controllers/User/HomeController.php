<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\UserPoint;
use App\Models\UserPointHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if (in_array(strtoupper(Auth::user()->role ?? ''), ['INTERNAL', 'ADMIN'], true)) {
            return redirect()->route('dashboard.admin');
        }

        $month = $request->input('month', '');
        $year = $request->input('year', date('Y'));

        $eventsQuery = Event::query()->orderByDesc('date');
        if ($month !== '' && $month !== null) {
            $eventsQuery->whereMonth('date', (int) $month);
        }
        if ($year !== '' && $year !== null) {
            $eventsQuery->whereYear('date', (int) $year);
        }
        $events = $eventsQuery->get();

        $userId = Auth::id();
        $userRsvps = Rsvp::where('user_id', $userId)->with('event')->get();
        $userRsvpsByEvent = $userRsvps->keyBy('event_id');
        $rsvp_count = $userRsvps->count();

        $currentPeriod = Event::getCurrentPeriod();
        $currentPeriodEvents = Event::where('priode', $currentPeriod)->orderBy('date')->get();
        $currentPeriodMaxPoints = (float) $currentPeriodEvents->sum('point');
        $currentPeriodPoints = (float) (UserPoint::where('user_id', $userId)
            ->where('periode', $currentPeriod)
            ->value('point') ?? 0);
        $totalPointsAll = (float) UserPoint::where('user_id', $userId)->sum('point');
        $currentPeriodRsvpCount = $userRsvps->filter(fn ($r) => optional($r->event)->priode === $currentPeriod)->count();
        $pendingCount = $userRsvps->where('status', 'PENDING')->count();

        $displayYear = $year !== '' ? (int) $year : (int) date('Y');
        $periodSlots = [
            ['label' => 'Jan–Feb', 'key' => "Januari - Februari {$displayYear}"],
            ['label' => 'Mar–Apr', 'key' => "Maret - April {$displayYear}"],
            ['label' => 'Mei–Jun', 'key' => "Mei - Juni {$displayYear}"],
            ['label' => 'Jul–Agu', 'key' => "Juli - Agustus {$displayYear}"],
            ['label' => 'Sep–Okt', 'key' => "September - Oktober {$displayYear}"],
            ['label' => 'Nov–Des', 'key' => "November - Desember {$displayYear}"],
        ];
        $pointsByPeriod = UserPoint::where('user_id', $userId)->pluck('point', 'periode');
        $periodChartData = array_map(fn ($slot) => [
            'label' => $slot['label'],
            'points' => (float) ($pointsByPeriod[$slot['key']] ?? 0),
            'isCurrent' => $slot['key'] === $currentPeriod,
        ], $periodSlots);

        $availableYears = Event::pluck('date')
            ->filter()
            ->map(fn ($d) => (int) substr((string) $d, 0, 4))
            ->unique()
            ->sortDesc()
            ->values();
        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        return view('pages.users.dashboard', compact(
            'events',
            'rsvp_count',
            'month',
            'year',
            'availableYears',
            'userRsvpsByEvent',
            'currentPeriod',
            'currentPeriodEvents',
            'currentPeriodMaxPoints',
            'currentPeriodPoints',
            'currentPeriodRsvpCount',
            'totalPointsAll',
            'pendingCount',
            'periodChartData',
            'displayYear'
        ));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        $existingRsvp = Rsvp::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();
        $deduction = UserPointHistory::where('user_id', Auth::id())
            ->where('description', 'Tidak konfirmasi hadir di event ' . $event->name)
            ->first();

        return view('pages.users.acara.index', compact('event', 'existingRsvp', 'deduction'));
    }

    public function historyRsvp()
    {
        $userId = Auth::id();

        $rsvps = Rsvp::where('user_id', $userId)
            ->whereHas('event')
            ->with('event')
            ->latest()
            ->get()
            ->groupBy('event.priode');

        return view('pages.users.history_rsvp', compact('rsvps'));
    }

    public function leaderboardPeriode(Request $request)
    {
        $availablePeriods = Event::pluck('priode')->unique()->sort()->values();
        $currentPeriod = Event::getCurrentPeriod();
        $selectedPeriod = $request->periode ?? $currentPeriod;

        $ranking = User::whereRaw('LOWER(COALESCE(role, "")) NOT IN (?, ?)', ['admin', 'internal'])
            ->with(['rsvp' => function ($query) use ($selectedPeriod) {
                $query->whereIn('status', ['APPROVED', 'HALF_TIME'])
                    ->whereHas('event', function ($q) use ($selectedPeriod) {
                        $q->where('priode', $selectedPeriod);
                    })
                    ->with('event');
            }])
            ->get()
            ->map(function ($user) {
                $user->total_points = $user->rsvp->sum(function ($rsvp) {
                    $point = (float) ($rsvp->event->point ?? 0);
                    return $rsvp->status === 'HALF_TIME' ? $point / 2 : $point;
                });
                return $user;
            })
            ->sortByDesc('total_points')
            ->values();

        return view('pages.users.leaderboard_periode', compact('ranking', 'selectedPeriod', 'availablePeriods'));
    }

    public function leaderboardMonth(Request $request)
    {
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));

        $users = User::whereHas('rsvp', function ($query) use ($month, $year) {
            $query->whereIn('status', ['APPROVED', 'HALF_TIME'])
                ->whereHas('event', function ($q) use ($month, $year) {
                    $q->whereMonth('date', $month)
                        ->whereYear('date', $year);
                });
        })
            ->with(['rsvp' => function ($query) use ($month, $year) {
                $query->whereIn('status', ['APPROVED', 'HALF_TIME'])
                    ->whereHas('event', function ($q) use ($month, $year) {
                        $q->whereMonth('date', $month)
                            ->whereYear('date', $year);
                    })
                    ->with('event');
            }])
            ->get();

        $ranking = $users->map(function ($user) {
            $user->total_points = $user->rsvp->sum(function ($rsvp) {
                $point = (float) ($rsvp->event->point ?? 0);
                return $rsvp->status === 'HALF_TIME' ? $point / 2 : $point;
            });
            return $user;
        })
            ->sortByDesc('total_points')
            ->values();

        return view('pages.users.leaderboard_month', compact('ranking', 'month', 'year'));
    }
}
