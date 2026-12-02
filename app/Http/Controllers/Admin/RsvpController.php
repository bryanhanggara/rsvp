<?php

namespace App\Http\Controllers\Admin;

use DB;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\Event;
use App\Models\UserPoint;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\UserPointHistory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\UniqueConstraintViolationException;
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
                => 'Tidak hadir di event: ' . $event->name,
            default
                => "Penyesuaian status RSVP ({$oldStatus} -> {$newStatus}) event: " . $event->name,
        };

        return [
            'id' => Str::uuid(),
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
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:10240',
        ]);

        $event = Event::find($request->event_id);
        $user = Auth::user();

        // mengecek apakah user sudah RSVP ke acara ini sebelum menyimpan file
        if (Rsvp::where('user_id', $user->id)->where('event_id', $event->id)->exists()) {
            Alert::error('Ups!', 'Kamu sudah pernah RSVP ke acara ini');
            return redirect()->back();
        }

        $imagePath = $request->file('image')->store('rsvp_images', 'public');

        // kalau ga ada buat rsvp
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

        // //mengecek user dah ada user_point di priode acara ini 
        // $userPoint = UserPoint::where('user_id', $user->id)
        //                   ->where('periode', $event->priode)
        //                   ->first();

        // if ($userPoint) {
        // // Jika user_point sudah ada di periode ini, update point
        // $userPoint->increment('point', $event->point);
        // } else {
        //     // Jika periode baru, buat user_point baru
        //     UserPoint::create([
        //         'user_id' => $user->id,
        //         'periode' => $event->priode,
        //         'point' => $event->point,
        //     ]);
        // }

        Alert::success('Yeay', 'Berhasil rsvp acara ini, Mohon tunggu verifikasi internal ya');
        return redirect()->back();
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:PENDING,REJECTED,APPROVED,ABSENT,HALF_TIME',
        ]);

        $rsvp = Rsvp::findOrFail($id);
        $oldStatus = $rsvp->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            Alert::info('Info', 'Status RSVP tidak berubah');
            return redirect()->back();
        }

        $event = $rsvp->event;
        $user = $rsvp->user;

        // Update status RSVP
        $rsvp->update(['status' => $newStatus]);

        $history = $this->applyPointDelta($user, $event, $oldStatus, $newStatus);
        if ($history !== null) {
            UserPointHistory::create($history);
        }

        Alert::success('Berhasil', 'Status RSVP berhasil diperbarui');
        return redirect()->back();
    }

    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'rsvp_ids' => 'required|array',
            'rsvp_ids.*' => 'exists:rsvps,id',
            'status' => 'required|in:PENDING,REJECTED,APPROVED,ABSENT,HALF_TIME',
        ]);

        $rsvpIds = $request->rsvp_ids;
        $newStatus = $request->status;

        // Ambil semua RSVP yang dipilih
        $rsvps = Rsvp::whereIn('id', $rsvpIds)->get();

        // Cek apakah ada yang sudah memiliki status yang sama
        foreach ($rsvps as $rsvp) {
            if ($rsvp->status === $newStatus) {
                Alert::error('Gagal', 'Salah satu peserta sudah memiliki status ' . $newStatus . '. Ulangi lagi.');
                return redirect()->back();
            }
        }

        // Siapkan array untuk batch insert ke UserPointHistory
        $histories = [];

        foreach ($rsvps as $rsvp) {
            $oldStatus = $rsvp->status;
            $event = $rsvp->event;
            $user = $rsvp->user;

            // Update status RSVP
            $rsvp->update(['status' => $newStatus]);

            $history = $this->applyPointDelta($user, $event, $oldStatus, $newStatus);
            if ($history !== null) {
                $histories[] = $history;
            }
        }

        if (!empty($histories)) {
            UserPointHistory::insert($histories);
        }

        Alert::success('Berhasil', 'Status RSVP berhasil diperbarui secara massal');
        return redirect()->back();
    }

    /**
     * APPROVED: 100% poin kegiatan
     * HALF_TIME: 50% poin (panitia tidak hadir hari-H / datang setengah hari / pulang duluan)
     * ABSENT: 0 poin
     */
    private function applyPointsForStatus(UserPoint $userPoint, Event $event, string $status): ?array
    {
        $halfPoint = $event->point / 2;

        if ($status === 'APPROVED') {
            $userPoint->increment('point', $event->point);

            return [
                'point' => $event->point,
                'description' => "Menghadiri event: " . $event->name,
            ];
        }

        if ($status === 'HALF_TIME') {
            $userPoint->increment('point', $halfPoint);

            return [
                'point' => $halfPoint,
                'description' => "Half-Time event: " . $event->name,
            ];
        }

        if ($status === 'ABSENT') {
            return [
                'point' => 0,
                'description' => "Tidak hadir di event: " . $event->name,
            ];
        }

        return null;
    }

    public function deductPointsForNonRsvp($eventId, $userId)
    {
        $event = Event::findOrFail($eventId);
        $user = User::findOrFail($userId);

        // Cek apakah UserPoint tersedia
        $userPoint = UserPoint::where('user_id', $user->id)
                            ->where('periode', $event->priode)
                            ->first();

        if (!$userPoint) {
            Alert::error('Oops!', 'User tidak memiliki poin di periode ini.');
            return redirect()->back();
        }

        // Hitung pengurangan point tanpa menjadi negatif
        $newPoint = max($userPoint->point - $event->point, 0);

        // Update poin di UserPoint
        $userPoint->update([
            'point' => $newPoint
        ]);

        // Catat riwayat pengurangan di UserPointHistory
        UserPointHistory::create([
            'user_id' => $user->id,
            'user_point_id' => $userPoint->id,
            'point' => -$event->point, // Gunakan nilai negatif untuk pengurangan
            'periode' => $event->priode,
            'description' => 'Tidak konfirmasi hadir di event ' . $event->name
        ]);

        Alert::success('Yeay', 'Pengurangan Point Berhasil Dilakukan');
        return redirect()->back();
    }

}
