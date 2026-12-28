<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\UserPointHistory;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $availablePeriods = Event::pluck('priode')->unique()->sort()->values();
        $selectedPeriod = $request->input('priode', 'ALL');

        $query = Event::withCount([
            'rsvp',
            'rsvp as pending_rsvp_count' => fn ($q) => $q->where('status', 'PENDING'),
        ])->orderByDesc('date');

        if ($selectedPeriod !== 'ALL' && $selectedPeriod !== '') {
            $query->where('priode', $selectedPeriod);
        }

        $events = $query->get();

        return view('pages.admin.event.index', compact('events', 'availablePeriods', 'selectedPeriod'));
    }

    public function create()
    {
        return view('pages.admin.event.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'point' => 'required|numeric|min:1',
            'category' => 'required|in:akumulasi,tambahan',
        ]);

        $periode = Event::getPeriodForDate($request->date);

        Event::create([
            'name' => $request->name,
            'description' => $request->description,
            'date' => $request->date,
            'point' => $request->point,
            'priode' => $periode,
            'category' => $request->category,
        ]);

        Alert::success('Berhasil', 'Acara berhasil dibuat');
        return redirect()->route('event.index');
    }

    public function show(string $id)
    {
        $event = Event::findOrFail($id);
        $rsvps = $event->rsvp()->with('user')->latest()->get();

        $usersWhoRSVP = $rsvps->pluck('user_id')->toArray();

        $usersWithoutRSVP = User::whereRaw('LOWER(COALESCE(role, "")) NOT IN (?, ?)', ['admin', 'internal'])
            ->whereNotIn('id', $usersWhoRSVP)
            ->orderBy('name')
            ->get()
            ->reject(fn ($u) => $u->isAlumni())
            ->values();

        $deductedUserIds = UserPointHistory::where('description', 'Tidak konfirmasi hadir di event ' . $event->name)
            ->pluck('user_id')
            ->toArray();

        return view('pages.admin.event.show', compact('event', 'rsvps', 'usersWithoutRSVP', 'deductedUserIds'));
    }

    public function edit(string $id)
    {
        $event = Event::findOrFail($id);
        return view('pages.admin.event.edit', compact('event'));
    }

    public function update(Request $request, string $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'point' => 'required|numeric|min:1',
            'category' => 'required|in:akumulasi,tambahan',
        ]);

        $periode = Event::getPeriodForDate($request->date);

        $event->update([
            'name' => $request->name,
            'description' => $request->description,
            'date' => $request->date,
            'point' => $request->point,
            'priode' => $periode,
            'category' => $request->category,
        ]);

        Alert::success('Berhasil', 'Acara berhasil diperbarui');
        return redirect()->route('event.index');
    }

    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        Alert::success('Berhasil', 'Acara berhasil dihapus');
        return redirect()->back();
    }
}
