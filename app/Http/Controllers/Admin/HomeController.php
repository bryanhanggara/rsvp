<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UserPointsExport;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\UserPointHistory;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class HomeController extends Controller
{
    public function index()
    {
        $users_count = User::whereRaw('LOWER(COALESCE(role, "")) NOT IN (?, ?)', ['admin', 'internal'])
            ->get()
            ->reject(fn ($u) => $u->isAlumni())
            ->count();
        $events_count = Event::count();
        $currentPeriod = Event::getCurrentPeriod();
        $totalEvents = Event::countEventsInCurrentPeriod();
        $pendingCount = Rsvp::where('status', 'PENDING')->count();
        $approvedCount = Rsvp::whereIn('status', ['APPROVED', 'HALF_TIME'])->count();

        $recentEvents = Event::withCount([
            'rsvp',
            'rsvp as pending_rsvp_count' => fn ($q) => $q->where('status', 'PENDING'),
        ])->orderByDesc('date')->take(6)->get();

        $pendingRsvps = Rsvp::with(['user', 'event'])
            ->where('status', 'PENDING')
            ->whereHas('event')
            ->whereHas('user')
            ->latest()
            ->take(5)
            ->get();

        $chartEvents = Event::withCount([
            'rsvp as approved_count' => fn ($q) => $q->whereIn('status', ['APPROVED', 'HALF_TIME']),
            'rsvp as pending_count' => fn ($q) => $q->where('status', 'PENDING'),
        ])->orderByDesc('date')->take(5)->get()->reverse()->values();

        return view('pages.admin.dashboard', compact(
            'users_count',
            'events_count',
            'totalEvents',
            'currentPeriod',
            'pendingCount',
            'approvedCount',
            'recentEvents',
            'pendingRsvps',
            'chartEvents'
        ));
    }

    public function rankingBeswan(Request $request)
    {
        $availablePeriods = Event::pluck('priode')->unique()->sort()->values();
        $currentPeriod = Event::getCurrentPeriod();
        $selectedPeriod = $request->periode ?? $currentPeriod;

        $ranking = User::whereRaw('LOWER(COALESCE(role, "")) NOT IN (?, ?)', ['admin', 'internal'])
            ->with([
                'points' => function ($query) use ($selectedPeriod) {
                    $query->where('periode', $selectedPeriod);
                },
                'rsvp' => function ($query) use ($selectedPeriod) {
                    $query->whereIn('status', ['APPROVED', 'HALF_TIME'])
                        ->whereHas('event', function ($q) use ($selectedPeriod) {
                            $q->where('priode', $selectedPeriod);
                        })
                        ->with('event');
                },
            ])
            ->withSum(['points as total_points' => function ($query) use ($selectedPeriod) {
                $query->where('periode', $selectedPeriod);
            }], 'point')
            ->withCount(['rsvp as total_rsvp' => function ($query) use ($selectedPeriod) {
                $query->whereIn('status', ['APPROVED', 'HALF_TIME'])
                    ->whereHas('event', function ($q) use ($selectedPeriod) {
                        $q->where('priode', $selectedPeriod);
                    });
            }])
            ->orderByDesc('total_points')
            ->get();

        return view('pages.admin.ranking', compact('ranking', 'selectedPeriod', 'availablePeriods'));
    }

    public function monthlyLeaderboard(Request $request)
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

        return view('pages.admin.leaderboard_month', compact('ranking', 'month', 'year'));
    }

    public function pointsByMonth(Request $request)
    {
        $month = (int) $request->input('month', date('m'));
        $year = (int) $request->input('year', date('Y'));

        $userPoints = UserPointHistory::getTotalPointsByMonthForAllUsers($month, $year);
        $eventPoints = Event::getEventPointsByMonth($month, $year);

        return view('pages.admin.all_users_points', compact('userPoints', 'month', 'year', 'eventPoints'));
    }

    public function exportPoints(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $fileName = 'user_points_' . $month . '_' . $year . '.xlsx';
        return Excel::download(new UserPointsExport($month, $year), $fileName);
    }
}
