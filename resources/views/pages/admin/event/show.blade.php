@extends('layouts.app')

@section('title', 'Verifikasi: ' . $event->name)

@section('main')
    @php
        $statusLabels = [
            'PENDING' => 'Menunggu',
            'APPROVED' => 'Diterima',
            'HALF_TIME' => 'Half-Time',
            'ABSENT' => 'Izin Tidak Hadir',
            'REJECTED' => 'Ditolak',
        ];
        $ptEvent = (float) $event->point == (int) $event->point ? (int) $event->point : $event->point;
        $statusCounts = [
            'ALL' => $rsvps->count(),
            'PENDING' => $rsvps->where('status', 'PENDING')->count(),
            'APPROVED' => $rsvps->where('status', 'APPROVED')->count(),
            'HALF_TIME' => $rsvps->where('status', 'HALF_TIME')->count(),
            'ABSENT' => $rsvps->where('status', 'ABSENT')->count(),
            'REJECTED' => $rsvps->where('status', 'REJECTED')->count(),
        ];
    @endphp

    <div style="margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
        <a href="{{ route('event.index') }}" class="btn btn-ghost btn-sm">
            <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M19 12H5m6 6-6-6 6-6"/></svg>
            Kembali ke daftar acara
        </a>
        <div style="display:flex;gap:8px;align-items:center">
            <span class="cat-pill cat-{{ $event->category === 'akumulasi' ? 'akumulasi' : 'tambahan' }}">{{ ucfirst($event->category ?? 'tambahan') }}</span>
            <span class="pts">{{ $ptEvent }} pts &middot; {{ \Carbon\Carbon::parse($event->date)->translatedFormat('d M Y') }}</span>
        </div>
    </div>

    {{-- Standalone Bulk Form (NO nested forms!) --}}
    <form id="bulk-form" action="{{ route('rsvp.bulkUpdateStatus') }}" method="POST" style="display:none">
        @csrf
        @method('PUT')
    </form>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>{{ $event->name }}</h3>
                <p>{{ $event->priode }}</p>
            </div>
            <div class="search-wrap" style="width:220px">
                <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="11" cy="11" r="6.5"/><path d="m19.5 19.5-3.8-3.8"/></svg>
                <input type="text" id="rsvp-search" class="input" placeholder="Cari nama beswan">
            </div>
        </div>

        <div class="pills" id="status-pills">
            @foreach (['ALL' => 'Semua', 'PENDING' => 'Menunggu', 'APPROVED' => 'Diterima', 'HALF_TIME' => 'Half-Time', 'ABSENT' => 'Izin Tidak Hadir', 'REJECTED' => 'Ditolak'] as $key => $label)
                <button type="button" class="pill {{ $key === 'ALL' ? 'active' : '' }}" data-filter="{{ $key }}">
                    {{ $label }}<span class="cnt">{{ $statusCounts[$key] }}</span>
                </button>
            @endforeach
        </div>

        <div id="bulk-bar" class="bulk-bar hidden">
            <strong id="bulk-count">0 dipilih</strong>
            <select name="status" form="bulk-form" class="input" style="width:auto;min-width:140px" required>
                <option value="APPROVED">Diterima</option>
                <option value="HALF_TIME">Half-Time</option>
                <option value="PENDING">Menunggu</option>
                <option value="ABSENT">Izin Tidak Hadir</option>
                <option value="REJECTED">Ditolak</option>
            </select>
            <button type="submit" form="bulk-form" class="btn btn-primary btn-sm">Terapkan ke terpilih</button>
            <button type="button" class="btn btn-ghost btn-sm" id="bulk-clear">Batal</button>
        </div>

        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:40px"><input type="checkbox" id="select-all"></th>
                        <th>Beswan</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th class="r">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rsvps as $item)
                        @php
                            $uName = $item->user->name ?? 'User';
                            $uDept = $item->user->departement ?? '-';
                            $init = collect(explode(' ', trim($uName)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr class="rsvp-item" data-status="{{ $item->status }}" data-name="{{ mb_strtolower($uName) }}">
                            <td><input type="checkbox" name="rsvp_ids[]" value="{{ $item->id }}" form="bulk-form" class="rsvp-cb"></td>
                            <td>
                                <div class="person">
                                    <span class="avatar">{{ $init }}</span>
                                    <div><strong>{{ $uName }}</strong><small>{{ $uDept }}</small></div>
                                </div>
                            </td>
                            <td>
                                <img class="thumb" loading="lazy" src="{{ asset('storage/' . $item->image) }}" alt="Bukti" onclick="openLightbox('{{ asset('storage/' . $item->image) }}', '{{ addslashes($uName . ' — ' . $event->name) }}')">
                            </td>
                            <td><span class="status st-{{ $item->status }}"><span class="dot"></span>{{ $statusLabels[$item->status] ?? $item->status }}</span></td>
                            <td class="r">
                                <div style="display:inline-flex;gap:6px;align-items:center">
                                    @if ($item->status !== 'APPROVED')
                                        <form action="{{ route('rsvp.updateStatus', $item->id) }}" method="POST" style="margin:0" class="js-approve-form" data-name="{{ $uName }}" data-current="{{ $item->status }}" data-point="{{ $ptEvent }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="APPROVED">
                                            <button type="submit" class="btn btn-ok-subtle btn-sm">Terima</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('rsvp.updateStatus', $item->id) }}" method="POST" style="margin:0">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="input js-status-select" style="height:34px;width:auto;min-width:124px" data-name="{{ $uName }}" data-current="{{ $item->status }}" data-point="{{ $ptEvent }}">
                                            @foreach ($statusLabels as $val => $lbl)
                                                <option value="{{ $val }}" {{ $item->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada RSVP untuk acara ini</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($rsvps as $item)
                @php
                    $uName = $item->user->name ?? 'User';
                    $uDept = $item->user->departement ?? '-';
                    $init = collect(explode(' ', trim($uName)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                @endphp
                <div class="m-card rsvp-item" data-status="{{ $item->status }}" data-name="{{ mb_strtolower($uName) }}">
                    <div class="m-card-top">
                        <div class="person">
                            <span class="avatar">{{ $init }}</span>
                            <div><strong>{{ $uName }}</strong><small>{{ $uDept }}</small></div>
                        </div>
                        <img class="thumb" loading="lazy" src="{{ asset('storage/' . $item->image) }}" alt="Bukti" onclick="openLightbox('{{ asset('storage/' . $item->image) }}', '{{ addslashes($uName . ' — ' . $event->name) }}')">
                    </div>
                    <div class="m-card-row">
                        <span class="status st-{{ $item->status }}"><span class="dot"></span>{{ $statusLabels[$item->status] ?? $item->status }}</span>
                        <small class="muted">Ketuk foto utk zoom</small>
                    </div>
                    <div class="m-card-actions">
                        @if ($item->status !== 'APPROVED')
                            <form action="{{ route('rsvp.updateStatus', $item->id) }}" method="POST" style="margin:0;display:flex" class="js-approve-form" data-name="{{ $uName }}" data-current="{{ $item->status }}" data-point="{{ $ptEvent }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="APPROVED">
                                <button type="submit" class="btn btn-ok-subtle btn-sm btn-block">Terima</button>
                            </form>
                        @endif
                        <form action="{{ route('rsvp.updateStatus', $item->id) }}" method="POST" style="margin:0;display:flex">
                            @csrf
                            @method('PUT')
                            <select name="status" class="input js-status-select" data-name="{{ $uName }}" data-current="{{ $item->status }}" data-point="{{ $ptEvent }}">
                                @foreach ($statusLabels as $val => $lbl)
                                    <option value="{{ $val }}" {{ $item->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty"><svg class="empty-orn" aria-hidden="true"><use href="#m-bolt"/></svg><span>Belum ada RSVP untuk acara ini</span></div>
            @endforelse
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h3>Belum RSVP</h3>
                <p>{{ $usersWithoutRSVP->count() }} beswan belum mengirim konfirmasi</p>
            </div>
        </div>

        <div class="d-table table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Beswan</th>
                        <th>Departemen</th>
                        <th class="r">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usersWithoutRSVP as $item)
                        @php
                            $already = in_array($item->id, $deductedUserIds ?? [], true);
                            $init = collect(explode(' ', trim($item->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr>
                            <td class="num muted">{{ $loop->iteration }}</td>
                            <td><div class="person"><span class="avatar">{{ $init }}</span><strong>{{ $item->name }}</strong></div></td>
                            <td class="secondary">{{ $item->departement ?: '-' }}</td>
                            <td class="r">
                                @if ($already)
                                    <button type="button" class="btn btn-subtle btn-sm" disabled>Sudah dipotong (-{{ $ptEvent }} pts)</button>
                                @else
                                    <form id="ded-{{ $item->id }}" action="{{ route('event.deductPoints', ['eventId' => $event->id, 'userId' => $item->id]) }}" method="POST" style="display:none">@csrf</form>
                                    <button type="button" class="btn btn-danger-ghost btn-sm" onclick="confirmDeductPoint('ded-{{ $item->id }}', '{{ addslashes($item->name) }}', '{{ $ptEvent }}')">Kurangi -{{ $ptEvent }} pts</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty"><span>Semua beswan sudah RSVP</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-cards">
            @forelse ($usersWithoutRSVP as $item)
                @php
                    $already = in_array($item->id, $deductedUserIds ?? [], true);
                    $init = collect(explode(' ', trim($item->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                @endphp
                <div class="m-card">
                    <div class="m-card-row">
                        <div class="person"><span class="avatar">{{ $init }}</span><div><strong>{{ $item->name }}</strong><small>{{ $item->departement ?: '-' }}</small></div></div>
                        @if ($already)
                            <button type="button" class="btn btn-subtle btn-sm" disabled>Dipotong</button>
                        @else
                            <button type="button" class="btn btn-danger-ghost btn-sm" onclick="confirmDeductPoint('ded-{{ $item->id }}', '{{ addslashes($item->name) }}', '{{ $ptEvent }}')">-{{ $ptEvent }} pts</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty"><span>Semua beswan sudah RSVP</span></div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    let activeStatus = 'ALL';
    const searchEl = document.getElementById('rsvp-search');
    const pills = document.querySelectorAll('#status-pills .pill');
    const items = document.querySelectorAll('.rsvp-item');
    const selectAll = document.getElementById('select-all');
    const bulkBar = document.getElementById('bulk-bar');
    const bulkCount = document.getElementById('bulk-count');
    const bulkClear = document.getElementById('bulk-clear');

    function applyFilter() {
        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        items.forEach(function (el) {
            const matchSt = activeStatus === 'ALL' || el.dataset.status === activeStatus;
            const matchName = !q || (el.dataset.name || '').includes(q);
            el.style.display = (matchSt && matchName) ? '' : 'none';
        });
    }

    function refreshBulk() {
        const checked = document.querySelectorAll('.rsvp-cb:checked');
        if (bulkBar && bulkCount) {
            bulkBar.classList.toggle('hidden', checked.length === 0);
            bulkCount.textContent = checked.length + ' dipilih';
        }
        document.querySelectorAll('.rsvp-cb').forEach(function (cb) {
            const row = cb.closest('tr');
            if (row) row.classList.toggle('selected-row', cb.checked);
        });
    }

    pills.forEach(function (p) {
        p.addEventListener('click', function () {
            pills.forEach(x => x.classList.remove('active'));
            p.classList.add('active');
            activeStatus = p.dataset.filter;
            applyFilter();
        });
    });

    if (searchEl) searchEl.addEventListener('input', applyFilter);

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('tr.rsvp-item').forEach(function (row) {
                if (row.style.display === 'none') return;
                const cb = row.querySelector('.rsvp-cb');
                if (cb) cb.checked = selectAll.checked;
            });
            refreshBulk();
        });
    }

    document.querySelectorAll('.rsvp-cb').forEach(cb => cb.addEventListener('change', refreshBulk));

    if (bulkClear) {
        bulkClear.addEventListener('click', function () {
            document.querySelectorAll('.rsvp-cb').forEach(cb => cb.checked = false);
            if (selectAll) selectAll.checked = false;
            refreshBulk();
        });
    }

    const STATUS_LABELS = {
        PENDING: 'Menunggu',
        APPROVED: 'Diterima',
        HALF_TIME: 'Half-Time',
        ABSENT: 'Izin Tidak Hadir',
        REJECTED: 'Ditolak'
    };

    function statusPoint(status, evPoint) {
        const pt = parseFloat(evPoint) || 0;
        if (status === 'APPROVED') return pt;
        if (status === 'HALF_TIME') return pt / 2;
        return 0;
    }

    function fmtPt(val) {
        const n = Math.round(Math.abs(val) * 100) / 100;
        return Number.isInteger(n) ? String(n) : String(n);
    }

    function confirmPointChange(opts) {
        if (window.showRsvpAlert) {
            return window.showRsvpAlert({
                icon: opts.icon || 'question',
                title: opts.title,
                text: opts.text,
                showCancelButton: true,
                confirmButtonText: opts.confirmText || 'Ya, lanjutkan',
                cancelButtonText: 'Batal'
            }).then(res => !!res.isConfirmed);
        }
        return Promise.resolve(confirm(opts.title + '\n' + opts.text));
    }

    function buildDeltaMessage(name, oldSt, newSt, evPoint) {
        const delta = statusPoint(newSt, evPoint) - statusPoint(oldSt, evPoint);
        const lbl = STATUS_LABELS[newSt] || newSt;
        if (delta > 0) {
            return {
                icon: 'question',
                title: 'Tambahkan +' + fmtPt(delta) + ' poin?',
                text: 'Ubah status ' + name + ' ke "' + lbl + '" dan tambahkan +' + fmtPt(delta) + ' poin?',
                confirmText: 'Ya, tambah poin'
            };
        }
        if (delta < 0) {
            return {
                icon: 'warning',
                title: 'Kurangi -' + fmtPt(delta) + ' poin?',
                text: 'Ubah status ' + name + ' ke "' + lbl + '" dan kurangi -' + fmtPt(delta) + ' poin?',
                confirmText: 'Ya, kurangi poin'
            };
        }
        return {
            icon: 'info',
            title: 'Ubah status RSVP?',
            text: 'Ubah status ' + name + ' ke "' + lbl + '" (tidak mengubah poin)?',
            confirmText: 'Ya, ubah status'
        };
    }

    document.querySelectorAll('.js-approve-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            const msg = buildDeltaMessage(form.dataset.name, form.dataset.current, 'APPROVED', form.dataset.point);
            confirmPointChange(msg).then(function (ok) {
                if (ok) {
                    form.dataset.confirmed = '1';
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll('.js-status-select').forEach(function (sel) {
        sel.addEventListener('change', function () {
            const oldSt = sel.dataset.current;
            const newSt = sel.value;
            if (oldSt === newSt) return;
            const msg = buildDeltaMessage(sel.dataset.name, oldSt, newSt, sel.dataset.point);
            confirmPointChange(msg).then(function (ok) {
                if (ok) {
                    sel.form.submit();
                } else {
                    sel.value = oldSt;
                }
            });
        });
    });

    const bulkForm = document.getElementById('bulk-form');
    if (bulkForm) {
        bulkForm.addEventListener('submit', function (e) {
            if (bulkForm.dataset.confirmed === '1') return;
            e.preventDefault();
            const checked = document.querySelectorAll('.rsvp-cb:checked');
            if (checked.length === 0) return;
            const statusSel = document.querySelector('[name="status"][form="bulk-form"]');
            const newSt = statusSel ? statusSel.value : 'APPROVED';
            const lbl = STATUS_LABELS[newSt] || newSt;
            const isDeduct = (newSt === 'REJECTED' || newSt === 'ABSENT' || newSt === 'PENDING');
            confirmPointChange({
                icon: isDeduct ? 'warning' : 'question',
                title: isDeduct ? 'Sesuaikan / kurangi poin massal?' : 'Tambahkan poin massal?',
                text: 'Terapkan status "' + lbl + '" ke ' + checked.length + ' beswan terpilih? Poin masing-masing beswan akan otomatis disesuaikan.',
                confirmText: 'Ya, terapkan'
            }).then(function (ok) {
                if (ok) {
                    bulkForm.dataset.confirmed = '1';
                    bulkForm.submit();
                }
            });
        });
    }

    window.confirmDeductPoint = function (formId, name, pt) {
        const form = document.getElementById(formId);
        if (!form) return;
        confirmPointChange({
            icon: 'warning',
            title: 'Kurangi -' + pt + ' poin?',
            text: 'Apakah kamu yakin ingin mengurangi ' + pt + ' poin milik ' + name + ' karena tidak RSVP acara ini?',
            confirmText: 'Ya, kurangi poin'
        }).then(function (ok) {
            if (ok) form.submit();
        });
    };
})();
</script>
@endpush
