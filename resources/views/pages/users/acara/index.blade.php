@extends('pages.users.layouts.app')

@section('title', 'Detail Acara')

@section('main')
    @php
        $statusLabels = [
            'PENDING' => 'Menunggu',
            'APPROVED' => 'Diterima',
            'HALF_TIME' => 'Half-Time',
            'ABSENT' => 'Izin Tidak Hadir',
            'REJECTED' => 'Ditolak',
        ];
        $r = $existingRsvp ?? null;
        $s1 = $r ? 'done' : 'active';
        $s2 = !$r ? '' : ($r->status === 'PENDING' ? 'active' : (in_array($r->status, ['REJECTED', 'ABSENT'], true) ? 'bad' : 'done'));
        $s3 = $r && in_array($r->status, ['APPROVED', 'HALF_TIME'], true) ? 'done' : '';
        $ptEarned = $r ? ($r->status === 'APPROVED' ? (float) $event->point : ($r->status === 'HALF_TIME' ? (float) $event->point / 2 : 0)) : 0;
        $ptEvent = (float) $event->point == (int) $event->point ? (int) $event->point : $event->point;
        $ptEarnedFmt = $ptEarned == (int) $ptEarned ? (int) $ptEarned : $ptEarned;
    @endphp

    <div style="margin-bottom:14px">
        <a href="{{ route('dashboard.user') }}" class="btn btn-ghost btn-sm">
            <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M19 12H5m6 6-6-6 6-6"/></svg>
            Kembali ke beranda
        </a>
    </div>

    <div class="stepper">
        <div class="step {{ $s1 }}">
            <span class="step-num">@if($s1==='done')<svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="m5.5 12.5 4.5 4.5 8.5-9"/></svg>@else 1 @endif</span>
            <div><strong>Kirim bukti</strong><small>{{ $r ? 'Foto sudah dikirim' : 'Upload foto hadir' }}</small></div>
        </div>
        <div class="step {{ $s2 }}">
            <span class="step-num">@if($s2==='done')<svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="m5.5 12.5 4.5 4.5 8.5-9"/></svg>@else 2 @endif</span>
            <div><strong>Dicek admin</strong><small>{{ !$r ? 'Menunggu upload' : ($statusLabels[$r->status] ?? $r->status) }}</small></div>
        </div>
        <div class="step {{ $s3 }}">
            <span class="step-num">@if($s3==='done')<svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="m5.5 12.5 4.5 4.5 8.5-9"/></svg>@else 3 @endif</span>
            <div><strong>Poin masuk</strong><small>{{ $s3 === 'done' ? 'Poin diterima' : 'Menunggu diterima' }}</small></div>
        </div>
    </div>

    <div class="split">
        <div class="panel panel-deco">
            <svg class="orn orn-spin" style="width:130px;height:130px;right:-36px;bottom:-40px;opacity:.1" aria-hidden="true"><use href="#ast-ice"/></svg>
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px">
                <span class="pts">+{{ $ptEvent }} pts</span>
            </div>
            <h1 style="font-size:21px;font-weight:700">{{ $event->name }}</h1>
            <div class="info-list">
                <div class="info-item"><small>Periode</small><strong>{{ $event->priode }}</strong></div>
                <div class="info-item"><small>Tanggal acara</small><strong>{{ \Carbon\Carbon::parse($event->date)->translatedFormat('d M Y') }}</strong></div>
            </div>
            <p class="secondary" style="font-size:13.5px;line-height:1.65">{{ strip_tags($event->description) }}</p>

            @if (!empty($deduction))
                <div class="alert-banner alert-err" style="margin-top:14px;margin-bottom:0">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 8v4.5M12 15.5h.01"/></svg>
                    <span>Poin dipotong {{ $deduction->point }} pts karena tidak RSVP acara ini.</span>
                </div>
            @endif
        </div>

        <div class="panel">
            <h3 style="margin-bottom:14px">{{ $r ? 'Status kehadiran' : 'Upload bukti hadir' }}</h3>

            @if ($r)
                <div class="status-card">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                        <span class="status st-{{ $r->status }}"><span class="dot"></span>{{ $statusLabels[$r->status] ?? $r->status }}</span>
                        <span class="pts {{ $ptEarned > 0 ? 'pts-pos' : '' }}">+{{ $ptEarnedFmt }} pts</span>
                    </div>
                    <img src="{{ asset('storage/' . $r->image) }}" alt="Bukti RSVP" loading="lazy" onclick="openLightbox('{{ asset('storage/' . $r->image) }}', '{{ addslashes($event->name) }}')">
                    <p class="muted" style="font-size:12px">Terkirim {{ $r->created_at->translatedFormat('d M Y') }}. Ketuk foto untuk memperbesar.</p>
                </div>
            @else
                <form action="{{ route('rsvp') }}" method="POST" enctype="multipart/form-data" id="rsvp-upload-form">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event->id }}">

                    <div id="dropzone" class="dropzone" onclick="document.getElementById('rsvp-file').click()">
                        <input id="rsvp-file" type="file" name="image" accept="image/jpeg,image/png,image/webp" hidden required>
                        <span class="ico-badge ib-navy">
                            <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M12 15V4.5M8 8.5l4-4 4 4M4.5 15.5v3a1.5 1.5 0 0 0 1.5 1.5h12a1.5 1.5 0 0 0 1.5-1.5v-3"/></svg>
                        </span>
                        <strong style="font-size:13.5px;font-weight:600" id="dz-label">Pilih atau tarik foto bukti ke sini</strong>
                        <small class="muted" style="font-size:12px">Format JPG, PNG, atau WebP (maks. 10 MB)</small>
                        <img id="preview-img" class="hidden" src="" alt="Preview bukti">
                    </div>

                    @error('image')
                        <div class="err-msg" style="margin-top:8px">{{ $message }}</div>
                    @enderror

                    <div style="margin-top:14px">
                        <button type="submit" id="submit-rsvp" class="btn btn-primary btn-block">Kirim RSVP</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const dz = document.getElementById('dropzone');
    const fi = document.getElementById('rsvp-file');
    const im = document.getElementById('preview-img');
    const lbl = document.getElementById('dz-label');
    const form = document.getElementById('rsvp-upload-form');
    const btn = document.getElementById('submit-rsvp');
    if (!dz || !fi) return;

    function showPreview(file) {
        if (!file || !file.type.startsWith('image/')) return;
        const rd = new FileReader();
        rd.onload = function (e) {
            im.src = e.target.result;
            im.classList.remove('hidden');
            if (lbl) lbl.textContent = file.name;
        };
        rd.readAsDataURL(file);
    }

    fi.addEventListener('change', function () { showPreview(fi.files[0]); });
    dz.addEventListener('dragover', function (e) { e.preventDefault(); dz.classList.add('drag'); });
    dz.addEventListener('dragleave', function () { dz.classList.remove('drag'); });
    dz.addEventListener('drop', function (e) {
        e.preventDefault();
        dz.classList.remove('drag');
        if (e.dataTransfer.files.length) {
            fi.files = e.dataTransfer.files;
            showPreview(e.dataTransfer.files[0]);
        }
    });

    if (form && btn) {
        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Mengirim...';
        });
    }
})();
</script>
@endpush
