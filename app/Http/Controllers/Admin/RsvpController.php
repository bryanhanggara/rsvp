<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\UserPoint;
use App\Models\UserPointHistory;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class RsvpController extends Controller
{
    private function statusPointValue(string $status, float|int $eventPoint): float|int
    {
        return match ($status) {
            'APPROVED' => $eventPoint,
            'HALF_TIME' => $eventPoint / 2,
            default => 0,
        };
    }

    private function applyPointDelta(User $user, Event $event, string $oldStatus, string $newStatus): ?array
    {
        $delta = $this->statusPointValue($newStatus, $event->point) - $this->statusPointValue($oldStatus, $event->point);
        if ($delta == 0 && $newStatus !== 'ABSENT') {
            return null;
        }

        $userPoint = UserPoint::firstOrCreate(
            ['user_id' => $user->id, 'periode' => $event->priode],
            ['point' => 0]
        );

        if ($delta > 0) {
            $userPoint->increment('point', $delta);
        } elseif ($delta < 0) {
            $userPoint->decrement('point', abs($delta));
        }

        $description = match (true) {
            $newStatus === 'APPROVED' && in_array($oldStatus, ['PENDING', 'REJECTED', 'ABSENT'], true)
                => 'Menghadiri event: ' . $event->name,
            $newStatus === 'HALF_TIME' && in_array($oldStatus, ['PENDING', 'REJECTED', 'ABSENT'], true)
                => 'Half-Time event: ' . $event->name,
            $newStatus === 'ABSENT' && in_array($oldStatus, ['PENDING', 'REJECTED'], true)
                => 'Izin tidak hadir di event: ' . $event->name,
            default
                => "Penyesuaian status RSVP ({$oldStatus} -> {$newStatus}) event: " . $event->name,
        };

        return [
            'id' => (string) Str::uuid(),
            'user_id' => $user->id,
            'user_point_id' => $userPoint->id,
            'point' => $delta,
            'description' => $description,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'image' => 'required|image|mimes:jpg,png,jpeg,webp|max:10240',
        ]);

        $event = Event::findOrFail($request->event_id);
        $user = Auth::user();

        if (Rsvp::where('user_id', $user->id)->where('event_id', $event->id)->exists()) {
            Alert::error('Ups!', 'Kamu sudah pernah RSVP ke acara ini');
            return redirect()->back();
        }

        $imagePath = $request->file('image')->store('rsvp_images', 'public');

        try {
            Rsvp::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'image' => $imagePath,
                'status' => 'PENDING',
            ]);
        } catch (UniqueConstraintViolationException $e) {
            Storage::disk('public')->delete($imagePath);
            Alert::error('Ups!', 'Kamu sudah pernah RSVP ke acara ini');
            return redirect()->back();
        }

        Alert::success('Berhasil', 'RSVP terkirim, mohon tunggu verifikasi internal ya');
        return redirect()->back();
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:PENDING,REJECTED,APPROVED,ABSENT,HALF_TIME',
        ]);

        $rsvp = Rsvp::with(['event', 'user'])->findOrFail($id);
        $oldStatus = $rsvp->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            Alert::info('Info', 'Status RSVP tidak berubah');
            return redirect()->back();
        }

        DB::transaction(function () use ($rsvp, $oldStatus, $newStatus) {
            $rsvp->update(['status' => $newStatus]);

            $history = $this->applyPointDelta($rsvp->user, $rsvp->event, $oldStatus, $newStatus);
            if ($history !== null) {
                UserPointHistory::create($history);
            }
        });

        Alert::success('Berhasil', 'Status RSVP berhasil diperbarui');
        return redirect()->back();
    }

    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'rsvp_ids' => 'required|array|min:1',
            'rsvp_ids.*' => 'exists:rsvps,id',
            'status' => 'required|in:PENDING,REJECTED,APPROVED,ABSENT,HALF_TIME',
        ]);

        $newStatus = $request->status;
        $rsvps = Rsvp::with(['event', 'user'])->whereIn('id', $request->rsvp_ids)->get();

        $updatedCount = 0;

        DB::transaction(function () use ($rsvps, $newStatus, &$updatedCount) {
            $histories = [];

            foreach ($rsvps as $rsvp) {
                if ($rsvp->status === $newStatus) {
                    continue;
                }

                $oldStatus = $rsvp->status;
                $rsvp->update(['status' => $newStatus]);

                $history = $this->applyPointDelta($rsvp->user, $rsvp->event, $oldStatus, $newStatus);
                if ($history !== null) {
                    $histories[] = $history;
                }
                $updatedCount++;
            }

            if (!empty($histories)) {
                UserPointHistory::insert($histories);
            }
        });

        if ($updatedCount === 0) {
            Alert::info('Info', 'Semua peserta terpilih sudah memiliki status ' . $newStatus);
            return redirect()->back();
        }

        Alert::success('Berhasil', "{$updatedCount} RSVP berhasil diperbarui ke {$newStatus}");
        return redirect()->back();
    }

    public function deductPointsForNonRsvp($eventId, $userId)
    {
        $event = Event::findOrFail($eventId);
        $user = User::findOrFail($userId);
        $deductDescription = 'Tidak konfirmasi hadir di event ' . $event->name;

        $alreadyDeducted = UserPointHistory::where('user_id', $user->id)
            ->where('description', $deductDescription)
            ->exists();

        if ($alreadyDeducted) {
            Alert::warning('Sudah Dipotong', 'Poin beswan ini sudah pernah dikurangi untuk acara tersebut.');
            return redirect()->back();
        }

        $userPoint = UserPoint::where('user_id', $user->id)
            ->where('periode', $event->priode)
            ->first();

        if (!$userPoint) {
            Alert::error('Oops!', 'User tidak memiliki poin di periode ini.');
            return redirect()->back();
        }

        DB::transaction(function () use ($userPoint, $user, $event, $deductDescription) {
            $newPoint = max($userPoint->point - $event->point, 0);

            $userPoint->update([
                'point' => $newPoint,
            ]);

            UserPointHistory::create([
                'user_id' => $user->id,
                'user_point_id' => $userPoint->id,
                'point' => -$event->point,
                'description' => $deductDescription,
            ]);
        });

        Alert::success('Berhasil', 'Pengurangan poin berhasil dilakukan');
        return redirect()->back();
    }
}
