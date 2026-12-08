@php
    $report = $report ?? null;
    $selectedEmployees = old('employees', $report ? $report->employees->pluck('id')->toArray() : []);
    $activitiesOld = old('activities', $report ? $report->activities->pluck('deskripsi')->toArray() : ['']);
    if (empty($activitiesOld)) { $activitiesOld = ['']; }
@endphp

<h5 class="mb-3"><i class="bi bi-calendar-event"></i> Waktu Pelaksanaan</h5>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Judul Report <span class="text-danger">*</span></label>
        <input type="text" name="judul" value="{{ old('judul', $report->judul ?? '') }}" class="form-control @error('judul') is-invalid @enderror" placeholder="cth. Monitoring &amp; Deployment Ring 3" required>
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label">Ring <span class="text-danger">*</span></label>
        <select name="ring" class="form-select @error('ring') is-invalid @enderror" required>
            @foreach (['R1', 'R2', 'R3'] as $ring)
                <option value="{{ $ring }}" {{ old('ring', $report->ring ?? '') === $ring ? 'selected' : '' }}>{{ $ring }}</option>
            @endforeach
        </select>
        @error('ring') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="tanggal" value="{{ old('tanggal', isset($report) ? $report->tanggal->format('Y-m-d') : '') }}" class="form-control @error('tanggal') is-invalid @enderror" required>
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label">Waktu Mulai</label>
        <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', $report->waktu_mulai ?? '') }}" class="form-control @error('waktu_mulai') is-invalid @enderror">
        @error('waktu_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label">Waktu Selesai</label>
        <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', $report->waktu_selesai ?? '') }}" class="form-control @error('waktu_selesai') is-invalid @enderror">
        @error('waktu_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<hr>

<h5 class="mb-3"><i class="bi bi-people"></i> Daftar Kehadiran</h5>
<div class="row mb-3">
    @foreach (['PSI', 'AVIRO', 'Lainnya'] as $tim)
        <div class="col-md-4">
            <label class="form-label fw-semibold">Tim {{ $tim }}</label>
            <div class="border rounded p-2" style="max-height: 180px; overflow-y: auto;">
                @forelse ($employees->where('tim', $tim) as $emp)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="employees[]" value="{{ $emp->id }}" id="emp{{ $emp->id }}"
                            {{ in_array($emp->id, $selectedEmployees) ? 'checked' : '' }}>
                        <label class="form-check-label" for="emp{{ $emp->id }}">{{ $emp->nama }}</label>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada employee tim {{ $tim }}.</p>
                @endforelse
            </div>
        </div>
    @endforeach
</div>

<hr>

<h5 class="mb-3"><i class="bi bi-hdd-network"></i> Metrik Agen (Agent Metrics)</h5>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Total Agent Connected</label>
        <input type="number" min="0" name="total_agent_connected" value="{{ old('total_agent_connected', $report->total_agent_connected ?? 0) }}" class="form-control @error('total_agent_connected') is-invalid @enderror">
        @error('total_agent_connected') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Total Agent Disconnected</label>
        <input type="number" min="0" name="total_agent_disconnected" value="{{ old('total_agent_disconnected', $report->total_agent_disconnected ?? 0) }}" class="form-control @error('total_agent_disconnected') is-invalid @enderror">
        @error('total_agent_disconnected') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Total Installed (Deployment)</label>
        <input type="number" min="0" name="total_agent_installed" value="{{ old('total_agent_installed', $report->total_agent_installed ?? 0) }}" class="form-control @error('total_agent_installed') is-invalid @enderror">
        @error('total_agent_installed') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<hr>

<h5 class="mb-3"><i class="bi bi-list-check"></i> Summary Activity</h5>
<div id="activity-list">
    @foreach ($activitiesOld as $i => $activity)
        <div class="input-group mb-2 activity-row">
            <span class="input-group-text"><i class="bi bi-dot"></i></span>
            <input type="text" name="activities[]" value="{{ $activity }}" class="form-control" placeholder="cth. Monitoring Ring 3: pelaksanaan pemantauan berkala pada seluruh endpoint.">
            <button type="button" class="btn btn-outline-danger btn-remove-activity"><i class="bi bi-x-lg"></i></button>
        </div>
    @endforeach
</div>
<button type="button" id="btn-add-activity" class="btn btn-sm btn-outline-primary mb-3">
    <i class="bi bi-plus-lg"></i> Tambah Poin Aktivitas
</button>

<div class="mb-3">
    <label class="form-label">Catatan Tambahan</label>
    <textarea name="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror" placeholder="Catatan lain di luar poin aktivitas di atas (opsional)">{{ old('catatan', $report->catatan ?? '') }}</textarea>
    @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@push('js')
<script>
    document.getElementById('btn-add-activity').addEventListener('click', function () {
        const wrapper = document.createElement('div');
        wrapper.className = 'input-group mb-2 activity-row';
        wrapper.innerHTML = `
            <span class="input-group-text"><i class="bi bi-dot"></i></span>
            <input type="text" name="activities[]" class="form-control" placeholder="Tambahkan poin aktivitas...">
            <button type="button" class="btn btn-outline-danger btn-remove-activity"><i class="bi bi-x-lg"></i></button>
        `;
        document.getElementById('activity-list').appendChild(wrapper);
    });

    document.getElementById('activity-list').addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-remove-activity');
        if (!btn) return;
        const rows = document.querySelectorAll('.activity-row');
        if (rows.length > 1) {
            btn.closest('.activity-row').remove();
        } else {
            btn.closest('.activity-row').querySelector('input').value = '';
        }
    });
</script>
@endpush
