@php
    $isAdminLayout = in_array(strtoupper(Auth::user()->role ?? ''), ['INTERNAL', 'ADMIN'], true);
    $genOptions = ['10', '11', '12'];
    $curGen = (string) old('gen', $user->gen ?? '');

    $angkatanOptions = array_map('strval', range(2020, (int) date('Y')));
    $curAngkatan = (string) old('angkatan', $user->angkatan ?? '');
    if ($curAngkatan !== '' && !in_array($curAngkatan, $angkatanOptions, true)) {
        $angkatanOptions[] = $curAngkatan;
    }

    $deptOptions = ['Internal', 'Eksternal', 'Medinfo', 'Riedu'];
    $curDept = trim((string) old('departement', $user->departement ?? ''));
    foreach ($deptOptions as $opt) {
        if (strcasecmp($curDept, $opt) === 0) {
            $curDept = $opt;
            break;
        }
    }
    if ($curDept !== '' && !in_array($curDept, $deptOptions, true)) {
        $deptOptions[] = $curDept;
    }

    $comdevOptions = ['Bank Sampah', 'Dwash', 'Bucing'];
    $curComdev = trim((string) old('comdev', $user->comdev ?? ''));
    $comdevAliases = [
        'bank sampah' => 'Bank Sampah',
        'bank sampah btn' => 'Bank Sampah',
        'dwash' => 'Dwash',
        'diwash' => 'Dwash',
        'bucing' => 'Bucing',
        'budidaya cacing' => 'Bucing',
    ];
    $curComdevLower = strtolower($curComdev);
    if (isset($comdevAliases[$curComdevLower])) {
        $curComdev = $comdevAliases[$curComdevLower];
    }
    if ($curComdev !== '' && !in_array($curComdev, $comdevOptions, true)) {
        $comdevOptions[] = $curComdev;
    }

    $initials = collect(explode(' ', trim($user->name ?? '')))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

    $checkFields = [
        'Nama' => !empty(trim((string) ($user->name ?? ''))),
        'Email' => !empty(trim((string) ($user->email ?? ''))),
        'Departemen' => !empty(trim((string) ($user->departement ?? ''))),
        'Comdev' => !empty(trim((string) ($user->comdev ?? ''))),
        'Gen' => !empty(trim((string) ($user->gen ?? ''))),
        'Angkatan' => !empty(trim((string) ($user->angkatan ?? ''))),
        'Jurusan' => !empty(trim((string) ($user->major ?? ''))),
    ];
    $filledCount = count(array_filter($checkFields));
    $totalFields = count($checkFields);
    $compPct = (int) round(($filledCount / $totalFields) * 100);
    $missingFields = array_keys(array_filter($checkFields, fn($v) => !$v));
    $firstName = explode(' ', trim($user->name ?? 'Teman'))[0];
@endphp

@extends($isAdminLayout ? 'layouts.app' : 'pages.users.layouts.app')

@section('title', 'Profil Saya')

@section('main')
    <div class="profile-hero">
        <div class="mascot-bubble">
            <svg viewBox="0 0 120 120" aria-hidden="true"><use href="#mascot-beswan"/></svg>
        </div>
        <div class="profile-hero-body">
            <h2>Halo, {{ $firstName }}!</h2>
            <p>{{ $filledCount === $totalFields ? 'Data profil kamu sudah lengkap dan siap dipakai.' : 'Yuk lengkapi data diri kamu biar rekap departemen & gen makin rapi.' }}</p>
            <div class="profile-pills">
                <span class="profile-pill is-role">{{ $isAdminLayout ? 'Admin Internal' : 'Beswan' }}</span>
                @if ($user->departement)
                    <span class="profile-pill">{{ $user->departement }}</span>
                @endif
                @if ($user->gen)
                    <span class="profile-pill">Gen {{ $user->gen }}</span>
                @endif
                @if ($user->comdev)
                    <span class="profile-pill">{{ $user->comdev }}</span>
                @endif
            </div>
        </div>
        <div class="prof-prog">
            <div class="prof-prog-top">
                <span>Kelengkapan profil</span>
                <strong>{{ $compPct }}%</strong>
            </div>
            <div class="prof-prog-bar"><i style="width:{{ $compPct }}%"></i></div>
            <small>
                @if (count($missingFields) === 0)
                    {{ $filledCount }}/{{ $totalFields }} data sudah terisi
                @else
                    Belum diisi: {{ implode(', ', array_slice($missingFields, 0, 2)) }}{{ count($missingFields) > 2 ? ', dll.' : '' }}
                @endif
            </small>
        </div>
    </div>

    <div class="split">
        <div class="panel">
            <div class="panel-head">
                <div class="person">
                    <span class="avatar" style="width:42px;height:42px;font-size:15px">{{ $initials ?: 'BS' }}</span>
                    <div>
                        <h3 style="margin:0">{{ $user->name }}</h3>
                        <p>{{ $isAdminLayout ? 'Admin Internal' : 'Beswan PKSE UNSRI' }} &middot; {{ $user->departement ?: 'Departemen belum diatur' }}</p>
                    </div>
                </div>
            </div>

            @if (session('profile_incomplete'))
                <div class="alert-banner alert-warn">{{ session('profile_incomplete') }}</div>
            @endif

            @if (session('status') === 'profile-updated')
                <div class="alert-banner alert-ok">Data profil berhasil disimpan.</div>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert-banner alert-warn" style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap">
                    <span>Email kamu belum terverifikasi.</span>
                    <form method="post" action="{{ route('verification.send') }}" style="margin:0">
                        @csrf
                        <button type="submit" class="btn btn-subtle btn-sm">Kirim ulang verifikasi</button>
                    </form>
                </div>
            @endif

            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-grid-2">
                    <div class="field">
                        <label for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" class="input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name')
                            <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" class="input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        @error('email')
                            <div class="err-msg">{{ $message }}</div>
                        @enderror
                        <small class="muted" style="font-size:11.5px;display:block;margin-top:4px">Jika email diubah, kamu perlu verifikasi ulang email baru.</small>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="departement">Departemen</label>
                        <select id="departement" name="departement" class="input @error('departement') is-invalid @enderror">
                            <option value="">Pilih departemen</option>
                            @foreach ($deptOptions as $dept)
                                <option value="{{ $dept }}" {{ $curDept === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                            @endforeach
                        </select>
                        @error('departement')
                            <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="comdev">Community Development</label>
                        <select id="comdev" name="comdev" class="input @error('comdev') is-invalid @enderror">
                            <option value="">Pilih comdev</option>
                            @foreach ($comdevOptions as $cd)
                                <option value="{{ $cd }}" {{ $curComdev === $cd ? 'selected' : '' }}>{{ $cd }}</option>
                            @endforeach
                        </select>
                        @error('comdev')
                            <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="gen">Gen</label>
                        <select id="gen" name="gen" class="input @error('gen') is-invalid @enderror">
                            <option value="">Pilih gen</option>
                            @foreach ($genOptions as $g)
                                <option value="{{ $g }}" {{ $curGen === $g ? 'selected' : '' }}>Gen {{ $g }}</option>
                            @endforeach
                        </select>
                        @error('gen')
                            <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="angkatan">Angkatan</label>
                        <select id="angkatan" name="angkatan" class="input @error('angkatan') is-invalid @enderror">
                            <option value="">Pilih angkatan</option>
                            @foreach ($angkatanOptions as $th)
                                <option value="{{ $th }}" {{ $curAngkatan === $th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                        @error('angkatan')
                            <div class="err-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="field">
                    <label for="major">Jurusan</label>
                    <input id="major" name="major" type="text" class="input @error('major') is-invalid @enderror" value="{{ old('major', $user->major) }}" placeholder="Contoh: Sistem Informasi">
                    @error('major')
                        <div class="err-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
            </form>
        </div>

        <div style="display:flex;flex-direction:column;gap:18px">
            <div class="panel" style="margin-bottom:0">
                <div class="panel-head">
                    <div>
                        <h3>Ubah password</h3>
                        <p>Gunakan password yang kuat dan tidak mudah ditebak</p>
                    </div>
                </div>

                @if (session('status') === 'password-updated')
                    <div class="alert-banner alert-ok">Password berhasil diperbarui.</div>
                @endif

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="field">
                        <label for="update_password_current_password">Password saat ini</label>
                        <input id="update_password_current_password" name="current_password" type="password" class="input @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password" placeholder="Masukkan password lama">
                        @if ($errors->updatePassword->has('current_password'))
                            <div class="err-msg">{{ $errors->updatePassword->first('current_password') }}</div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="update_password_password">Password baru</label>
                        <input id="update_password_password" name="password" type="password" class="input @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password" placeholder="Minimal 8 karakter">
                        @if ($errors->updatePassword->has('password'))
                            <div class="err-msg">{{ $errors->updatePassword->first('password') }}</div>
                        @endif
                    </div>

                    <div class="field">
                        <label for="update_password_password_confirmation">Konfirmasi password baru</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="input @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password" placeholder="Ulangi password baru">
                        @if ($errors->updatePassword->has('password_confirmation'))
                            <div class="err-msg">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Simpan password</button>
                </form>
            </div>

            <div class="panel" style="margin-bottom:0;border-color:rgba(190,30,70,.22)">
                <div class="panel-head">
                    <div>
                        <h3 style="color:var(--bad)">Hapus akun</h3>
                        <p>Akun beserta seluruh data terkait akan dihapus permanen</p>
                    </div>
                </div>

                <form id="delete-account-form" method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="field">
                        <label for="delete_account_password">Password konfirmasi</label>
                        <input id="delete_account_password" name="password" type="password" class="input @if($errors->userDeletion->has('password')) is-invalid @endif" placeholder="Masukkan password kamu" autocomplete="current-password" required>
                        @if ($errors->userDeletion->has('password'))
                            <div class="err-msg">{{ $errors->userDeletion->first('password') }}</div>
                        @endif
                    </div>

                    <button type="button" class="btn btn-danger-ghost btn-block" onclick="confirmDeleteAccount()">Hapus akun permanen</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function confirmDeleteAccount() {
    const form = document.getElementById('delete-account-form');
    const pw = document.getElementById('delete_account_password');
    if (!form || !pw) return;
    if (!pw.value.trim()) {
        pw.focus();
        if (window.showRsvpAlert) {
            window.showRsvpAlert({
                icon: 'warning',
                title: 'Masukkan password',
                text: 'Isi password konfirmasi terlebih dahulu sebelum menghapus akun.'
            });
        }
        return;
    }
    if (window.showRsvpAlert) {
        window.showRsvpAlert({
            icon: 'warning',
            title: 'Hapus akun permanen?',
            text: 'Seluruh data akun kamu akan dihapus dan tidak dapat dikembalikan.',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus akun',
            cancelButtonText: 'Batal'
        }).then(function (res) {
            if (res.isConfirmed) form.submit();
        });
    } else if (confirm('Yakin ingin menghapus akun ini secara permanen?')) {
        form.submit();
    }
}
</script>
@endpush
