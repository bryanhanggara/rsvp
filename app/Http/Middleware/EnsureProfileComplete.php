<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileComplete
{
    private const REQUIRED_FIELDS = [
        'name' => 'Nama',
        'email' => 'Email',
        'departement' => 'Departemen',
        'comdev' => 'Comdev',
        'gen' => 'Gen',
        'angkatan' => 'Angkatan',
        'major' => 'Jurusan',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (in_array(strtoupper($user->role ?? ''), ['INTERNAL', 'ADMIN'], true)) {
            return $next($request);
        }

        $missing = [];
        foreach (self::REQUIRED_FIELDS as $column => $label) {
            if (trim((string) ($user->{$column} ?? '')) === '') {
                $missing[] = $label;
            }
        }

        if (! empty($missing)) {
            return redirect()
                ->route('profile.edit')
                ->with('profile_incomplete', 'Lengkapi dulu data profil kamu (' . implode(', ', $missing) . ') sebelum menggunakan portal absensi.');
        }

        return $next($request);
    }
}
