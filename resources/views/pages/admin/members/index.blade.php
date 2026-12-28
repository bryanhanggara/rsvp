@extends('layouts.app')

@section('title', 'Kelola Anggota')

@section('main')
    <div class="page-head">
        <div>
            <h1>Kelola anggota</h1>
            <p>Lihat detail gen, angkatan, departemen, comdev, dan poin seluruh anggota</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat">
            <div><div class="stat-label">Total aktif</div><div class="stat-val">{{ $stats['total'] }}</div><div class="stat-note">{{ $stats['alumni'] }} alumni (Gen &lt; 10)</div></div>
            <span class="ico-badge ib-navy"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20.5v-1.8a3.7 3.7 0 0 0-3.7-3.7H6.7A3.7 3.7 0 0 0 3 18.7v1.8"/><circle cx="9.5" cy="7.5" r="3.5"/><path d="M21 20.5v-1.8a3.6 3.6 0 0 0-2.7-3.5M15.8 4.2a3.5 3.5 0 0 1 0 6.6"/></svg></span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Beswan</div><div class="stat-val">{{ $stats['beswan'] }}</div><div class="stat-note">Anggota aktif</div></div>
            <span class="ico-badge ib-cyan"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8.5" r="3.8"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg></span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Admin internal</div><div class="stat-val">{{ $stats['internal'] }}</div><div class="stat-note">Pengelola panel</div></div>
            <span class="ico-badge ib-gold"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5 19 6.5v5.5c0 4.2-2.8 7.5-7 8.8-4.2-1.3-7-4.6-7-8.8V6.5z"/><path d="m9.2 12.2 2 2 3.8-4"/></svg></span>
        </div>
        <div class="stat">
            <div><div class="stat-label">Email terverifikasi</div><div class="stat-val">{{ $stats['verified'] }}</div><div class="stat-note pos">Siap login &amp; RSVP</div></div>
            <span class="ico-badge ib-ok"><svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="12" cy="12" r="8.5"/><path d="m8.3 12.2 2.6 2.6 4.9-5.1"/></svg></span>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>Daftar anggota</h3>
                <p>{{ $members->count() }} anggota ditampilkan</p>
            </div>
            <form method="GET" action="{{ route('admin.members.index') }}" class="toolbar">
                <div class="search-wrap" style="width:210px">
                    <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="11" cy="11" r="6.5"/><path d="m19.5 19.5-3.8-3.8"/></svg>
                    <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari nama, email, jurusan">
                </div>
                <select name="gen" class="input" aria-label="Filter gen" onchange="this.form.submit()">
                    <option value="">Semua gen</option>
                    @foreach ($availableGens as $g)
                        <option value="{{ $g }}" {{ $gen === (string) $g ? 'selected' : '' }}>Gen {{ $g }}</option>
                    @endforeach
                </select>
                <select name="departement" class="input" aria-label="Filter departemen" onchange="this.form.submit()">
                    <option value="">Semua dept.</option>
                    @foreach ($availableDepartments as $d)
                        <option value="{{ $d }}" {{ $departement === (string) $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
                <select name="status" class="input" aria-label="Filter status keanggotaan" onchange="this.form.submit()">
                    <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Anggota aktif</option>
                    <option value="alumni" {{ $statusFilter === 'alumni' ? 'selected' : '' }}>Alumni (Gen &lt; 10)</option>
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua</option>
                </select>
                <select name="role" class="input" aria-label="Filter role" onchange="this.form.submit()">
                    <option value="">Semua role</option>
                    <option value="BESWAN" {{ $role === 'BESWAN' ? 'selected' : '' }}>Beswan</option>
                    <option value="INTERNAL" {{ $role === 'INTERNAL' ? 'selected' : '' }}>Internal</option>
                </select>
                @if ($search !== '' || $gen !== '' || $departement !== '' || $role !== '' || $statusFilter !== 'active')
                    <a href="{{ route('admin.members.index') }}" class="btn btn-ghost btn-sm">Reset</a>
                @endif
            </form>
        </div>

        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Gen / Angkatan</th>
                        <th>Departemen &amp; Comdev</th>
                        <th>Jurusan</th>
                        <th class="r">RSVP / Poin</th>
                        <th>Status</th>
                        <th class="r">Aksi</th>
                    </tr>
                </thead>
                <tbody data-see-more="12" data-see-more-step="15" data-see-more-label="anggota">
                    @forelse ($members as $m)
                        @php
                            $isInternal = in_array(strtoupper($m->role ?? ''), ['INTERNAL', 'ADMIN'], true);
                            $init = collect(explode(' ', trim($m->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                            $ptsVal = (float) ($m->total_points ?? 0);
                            $ptsFmt = $ptsVal == (int) $ptsVal ? (int) $ptsVal : $ptsVal;
                            $payload = [
                                'id' => $m->id,
                                'name' => $m->name,
                                'email' => $m->email,
                                'gen' => $m->gen ?? '',
                                'angkatan' => $m->angkatan ?? '',
                                'departement' => $m->departement ?? '',
                                'comdev' => $m->comdev ?? '',
                                'major' => $m->major ?? '',
                                'role' => $isInternal ? 'INTERNAL' : 'BESWAN',
                                'verified' => !is_null($m->email_verified_at),
                                'verifiedAt' => $m->email_verified_at ? $m->email_verified_at->translatedFormat('d M Y') : '',
                                'rsvpCount' => (int) ($m->rsvp_count ?? 0),
                                'approvedCount' => (int) ($m->approved_rsvp_count ?? 0),
                                'points' => $ptsFmt,
                                'updateUrl' => route('admin.members.update', $m->id),
                                'verifyUrl' => route('admin.members.verifyEmail', $m->id),
                            ];
                        @endphp
                        <tr>
                            <td>
                                <div class="person">
                                    <span class="avatar">{{ $init ?: 'BS' }}</span>
                                    <div>
                                        <strong>{{ $m->name }}</strong>
                                        <small>{{ $m->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="num">
                                @if ($m->gen)
                                    <span class="cat-pill cat-akumulasi">Gen {{ $m->gen }}</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                                @if ($m->angkatan)
                                    <br><small class="muted">Angkatan {{ $m->angkatan }}</small>
                                @endif
                            </td>
                            <td>
                                <strong style="font-weight:500">{{ $m->departement ?: '-' }}</strong>
                                <br><small class="muted">{{ $m->comdev ?: '-' }}</small>
                            </td>
                            <td class="secondary">{{ $m->major ?: '-' }}</td>
                            <td class="r num">
                                <strong>{{ $ptsFmt }} pts</strong>
                                <br><small class="muted">{{ $m->approved_rsvp_count }}/{{ $m->rsvp_count }} hadir</small>
                            </td>
                            <td>
                                @if ($isInternal)
                                    <span class="cat-pill cat-tambahan">Internal</span>
                                @elseif ($m->isAlumni())
                                    <span class="status st-NONE"><span class="dot"></span>Alumni</span>
                                @else
                                    <span class="status st-{{ $m->email_verified_at ? 'APPROVED' : 'PENDING' }}"><span class="dot"></span>{{ $m->email_verified_at ? 'Terverifikasi' : 'Belum verif' }}</span>
                                @endif
                            </td>
                            <td class="r">
                                <div style="display:inline-flex;gap:6px">
                                    <button type="button" class="btn btn-subtle btn-sm" onclick='openMemberDetail(@json($payload))'>Detail</button>
                                    <button type="button" class="btn btn-ghost btn-icon" title="Edit" aria-label="Edit" onclick='openMemberEdit(@json($payload))'>
                                        <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M4.5 19.5h4l10-10-4-4-10 10zM13 7l4 4"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada anggota yang cocok dengan filter</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards" data-see-more="8" data-see-more-mobile="6" data-see-more-step="8" data-see-more-label="anggota">
            @forelse ($members as $m)
                @php
                    $isInternal = in_array(strtoupper($m->role ?? ''), ['INTERNAL', 'ADMIN'], true);
                    $init = collect(explode(' ', trim($m->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    $ptsVal = (float) ($m->total_points ?? 0);
                    $ptsFmt = $ptsVal == (int) $ptsVal ? (int) $ptsVal : $ptsVal;
                    $payload = [
                        'id' => $m->id,
                        'name' => $m->name,
                        'email' => $m->email,
                        'gen' => $m->gen ?? '',
                        'angkatan' => $m->angkatan ?? '',
                        'departement' => $m->departement ?? '',
                        'comdev' => $m->comdev ?? '',
                        'major' => $m->major ?? '',
                        'role' => $isInternal ? 'INTERNAL' : 'BESWAN',
                        'verified' => !is_null($m->email_verified_at),
                        'verifiedAt' => $m->email_verified_at ? $m->email_verified_at->translatedFormat('d M Y') : '',
                        'rsvpCount' => (int) ($m->rsvp_count ?? 0),
                        'approvedCount' => (int) ($m->approved_rsvp_count ?? 0),
                        'points' => $ptsFmt,
                        'updateUrl' => route('admin.members.update', $m->id),
                        'verifyUrl' => route('admin.members.verifyEmail', $m->id),
                    ];
                @endphp
                <div class="m-card">
                    <div class="m-card-top">
                        <div class="person">
                            <span class="avatar">{{ $init ?: 'BS' }}</span>
                            <div style="min-width:0">
                                <strong>{{ $m->name }}</strong>
                                <small>{{ $m->departement ?: '-' }}@if($m->gen) &middot; Gen {{ $m->gen }}@endif</small>
                            </div>
                        </div>
                        <span class="pts">{{ $ptsFmt }} pts</span>
                    </div>
                    <div class="m-card-row">
                        @if ($isInternal)
                            <span class="cat-pill cat-tambahan">Internal</span>
                        @elseif ($m->isAlumni())
                            <span class="status st-NONE"><span class="dot"></span>Alumni</span>
                        @else
                            <span class="status st-{{ $m->email_verified_at ? 'APPROVED' : 'PENDING' }}"><span class="dot"></span>{{ $m->email_verified_at ? 'Terverifikasi' : 'Belum verif' }}</span>
                        @endif
                        <small class="muted">{{ $m->approved_rsvp_count }}/{{ $m->rsvp_count }} hadir</small>
                    </div>
                    <div class="m-card-actions">
                        <button type="button" class="btn btn-subtle btn-sm" onclick='openMemberDetail(@json($payload))'>Detail</button>
                        <button type="button" class="btn btn-ghost btn-sm" onclick='openMemberEdit(@json($payload))'>Edit</button>
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Tidak ada anggota yang cocok dengan filter</span></div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    window.openMemberDetail = function (m) {
        const badge = m.role === 'INTERNAL'
            ? '<span class="cat-pill cat-tambahan">Admin Internal</span>'
            : '<span class="cat-pill cat-akumulasi">Beswan</span>';
        const verifRow = m.verified
            ? '<span class="status st-APPROVED"><span class="dot"></span>Terverifikasi (' + esc(m.verifiedAt) + ')</span>'
            : '<span class="status st-PENDING"><span class="dot"></span>Belum terverifikasi</span>';
        const verifyBtn = !m.verified
            ? '<form method="POST" action="' + esc(m.verifyUrl) + '" style="margin:0"><input type="hidden" name="_token" value="' + esc(csrf) + '"><button type="submit" class="btn btn-ok-subtle btn-sm">Verifikasi email</button></form>'
            : '';

        window.openRsvpModal(
            '<div class="modal-head"><div><h3>' + esc(m.name) + '</h3><small class="muted">' + esc(m.email) + '</small></div>'
            + '<button type="button" class="btn btn-ghost btn-icon" onclick="closeRsvpModal()" aria-label="Tutup">'
            + '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>'
            + '</button></div>'
            + '<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">' + badge + verifRow + '</div>'
            + '<div class="info-list">'
            + '<div class="info-item"><small>Gen</small><strong>' + esc(m.gen ? 'Gen ' + m.gen : '-') + '</strong></div>'
            + '<div class="info-item"><small>Angkatan</small><strong>' + esc(m.angkatan || '-') + '</strong></div>'
            + '<div class="info-item"><small>Departemen</small><strong>' + esc(m.departement || '-') + '</strong></div>'
            + '<div class="info-item"><small>Comdev</small><strong>' + esc(m.comdev || '-') + '</strong></div>'
            + '<div class="info-item"><small>Jurusan</small><strong>' + esc(m.major || '-') + '</strong></div>'
            + '<div class="info-item"><small>Total Poin / Hadir</small><strong>' + esc(m.points) + ' pts &middot; ' + esc(m.approvedCount) + '/' + esc(m.rsvpCount) + '</strong></div>'
            + '</div>'
            + '<div class="modal-foot" style="justify-content:space-between;flex-wrap:wrap">'
            + verifyBtn
            + '<div style="display:flex;gap:8px;margin-left:auto">'
            + '<button type="button" class="btn btn-ghost btn-sm" onclick="closeRsvpModal()">Tutup</button>'
            + '<button type="button" class="btn btn-primary btn-sm" id="md-edit-btn">Edit data</button>'
            + '</div></div>',
            false
        );
        document.getElementById('md-edit-btn').onclick = function () {
            window.openMemberEdit(m);
        };
    };

    window.openMemberEdit = function (m) {
        window.openRsvpModal(
            '<div class="modal-head"><h3>Edit anggota</h3>'
            + '<button type="button" class="btn btn-ghost btn-icon" onclick="closeRsvpModal()" aria-label="Tutup">'
            + '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>'
            + '</button></div>'
            + '<form method="POST" action="' + esc(m.updateUrl) + '">'
            + '<input type="hidden" name="_token" value="' + esc(csrf) + '">'
            + '<input type="hidden" name="_method" value="PUT">'
            + '<div class="field"><label>Nama lengkap</label><input class="input" name="name" value="' + esc(m.name) + '" required></div>'
            + '<div class="form-grid-2">'
            + '<div class="field"><label>Gen</label><input class="input" name="gen" value="' + esc(m.gen) + '" placeholder="Contoh: 11"></div>'
            + '<div class="field"><label>Angkatan</label><input class="input" name="angkatan" value="' + esc(m.angkatan) + '" placeholder="Contoh: 2024"></div>'
            + '</div>'
            + '<div class="form-grid-2">'
            + '<div class="field"><label>Departemen</label><input class="input" name="departement" value="' + esc(m.departement) + '" placeholder="Contoh: Medinfo"></div>'
            + '<div class="field"><label>Comdev</label><input class="input" name="comdev" value="' + esc(m.comdev) + '" placeholder="Nama comdev"></div>'
            + '</div>'
            + '<div class="form-grid-2">'
            + '<div class="field"><label>Jurusan</label><input class="input" name="major" value="' + esc(m.major) + '" placeholder="Jurusan kuliah"></div>'
            + '<div class="field"><label>Role</label><select class="input" name="role">'
            + '<option value="BESWAN"' + (m.role === 'BESWAN' ? ' selected' : '') + '>Beswan</option>'
            + '<option value="INTERNAL"' + (m.role === 'INTERNAL' ? ' selected' : '') + '>Admin Internal</option>'
            + '</select></div>'
            + '</div>'
            + '<div class="modal-foot">'
            + '<button type="button" class="btn btn-ghost btn-sm" onclick="closeRsvpModal()">Batal</button>'
            + '<button type="submit" class="btn btn-primary btn-sm">Simpan perubahan</button>'
            + '</div></form>',
            false
        );
    };
})();
</script>
@endpush
