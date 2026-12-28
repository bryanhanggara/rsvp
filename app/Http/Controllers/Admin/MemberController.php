<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $gen = trim((string) $request->query('gen', ''));
        $departement = trim((string) $request->query('departement', ''));
        $role = strtoupper(trim((string) $request->query('role', '')));
        $statusFilter = strtolower(trim((string) $request->query('status', 'active')));
        if (!in_array($statusFilter, ['active', 'alumni', 'all'], true)) {
            $statusFilter = 'active';
        }

        $allUsers = User::query()
            ->select(['id', 'gen', 'departement', 'role', 'email_verified_at'])
            ->get();

        $availableGens = $allUsers->pluck('gen')->filter(fn ($v) => $v !== null && trim($v) !== '')->unique()->sort()->values();
        $availableDepartments = $allUsers->pluck('departement')->filter(fn ($v) => $v !== null && trim($v) !== '')->unique()->sort()->values();

        $alumniCount = $allUsers->filter(fn ($u) => $u->isAlumni())->count();
        $activeBeswanCount = $allUsers->filter(fn ($u) => !in_array(strtoupper($u->role ?? ''), ['INTERNAL', 'ADMIN'], true) && !$u->isAlumni())->count();

        $stats = [
            'total' => $allUsers->count() - $alumniCount,
            'alumni' => $alumniCount,
            'beswan' => $activeBeswanCount,
            'internal' => $allUsers->filter(fn ($u) => in_array(strtoupper($u->role ?? ''), ['INTERNAL', 'ADMIN'], true))->count(),
            'verified' => $allUsers->filter(fn ($u) => !$u->isAlumni() && !is_null($u->email_verified_at))->count(),
        ];

        $query = User::query()
            ->withCount([
                'rsvp',
                'rsvp as approved_rsvp_count' => fn ($q) => $q->whereIn('status', ['APPROVED', 'HALF_TIME']),
            ])
            ->withSum('points as total_points', 'point');

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('major', 'like', $like)
                    ->orWhere('comdev', 'like', $like)
                    ->orWhere('departement', 'like', $like);
            });
        }

        if ($gen !== '') {
            $query->where('gen', $gen);
        }

        if ($departement !== '') {
            $query->where('departement', $departement);
        }

        if (in_array($role, ['BESWAN', 'INTERNAL'], true)) {
            if ($role === 'INTERNAL') {
                $query->whereIn('role', ['INTERNAL', 'ADMIN', 'internal', 'admin']);
            } else {
                $query->whereRaw('UPPER(COALESCE(role, ?)) NOT IN (?, ?)', ['BESWAN', 'INTERNAL', 'ADMIN']);
            }
        }

        $members = $query->orderBy('name')->get();

        if ($statusFilter === 'active') {
            $members = $members->reject(fn ($u) => $u->isAlumni())->values();
        } elseif ($statusFilter === 'alumni') {
            $members = $members->filter(fn ($u) => $u->isAlumni())->values();
        }

        return view('pages.admin.members.index', compact(
            'members',
            'stats',
            'availableGens',
            'availableDepartments',
            'search',
            'gen',
            'departement',
            'role',
            'statusFilter'
        ));
    }

    public function update(Request $request, string $id)
    {
        $member = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gen' => ['nullable', 'string', 'max:50'],
            'angkatan' => ['nullable', 'string', 'max:20'],
            'departement' => ['nullable', 'string', 'max:255'],
            'comdev' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:BESWAN,INTERNAL'],
        ]);

        if (Auth::id() === $member->id && $validated['role'] !== 'INTERNAL') {
            Alert::warning('Perhatian', 'Kamu tidak bisa menurunkan role akun admin milikmu sendiri.');
            return redirect()->back();
        }

        $member->update([
            'name' => $validated['name'],
            'gen' => $validated['gen'] ?: null,
            'angkatan' => $validated['angkatan'] ?: null,
            'departement' => $validated['departement'] ?: null,
            'comdev' => $validated['comdev'] ?: null,
            'major' => $validated['major'] ?: null,
            'role' => $validated['role'],
        ]);

        Alert::success('Berhasil', 'Data anggota berhasil diperbarui');
        return redirect()->back();
    }

    public function verifyEmail(string $id)
    {
        $member = User::findOrFail($id);

        if ($member->email_verified_at) {
            Alert::info('Info', 'Email anggota ini sudah terverifikasi sebelumnya.');
            return redirect()->back();
        }

        $member->email_verified_at = now();
        $member->save();

        Alert::success('Berhasil', 'Email ' . $member->name . ' berhasil diverifikasi');
        return redirect()->back();
    }
}
