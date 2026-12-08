<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Summary Report {{ $report->ring }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 2px; }
        h2 { font-size: 14px; margin-top: 18px; margin-bottom: 6px; border-bottom: 1px solid #ccc; padding-bottom: 3px; }
        .badge { display: inline-block; background: #0d6efd; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        table.meta td { padding: 2px 6px 2px 0; vertical-align: top; }
        table.metrics { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.metrics th, table.metrics td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        table.metrics th { background: #f2f2f2; }
        ul.activities { margin: 4px 0 0 0; padding-left: 18px; }
        ul.activities li { margin-bottom: 4px; }
        .footer { margin-top: 24px; font-size: 10px; color: #777; }
    </style>
</head>
<body>
    <h1>{{ $report->judul }} <span class="badge">{{ $report->ring }}</span></h1>
    <p style="margin-top:0;color:#666;">Summary Report Pekerjaan &mdash; Cortex XDR Agent Deployment</p>

    <h2>Waktu Pelaksanaan</h2>
    <table class="meta">
        <tr><td><strong>Hari/Tanggal</strong></td><td>: {{ $report->tanggal->translatedFormat('l, j F Y') }}</td></tr>
        <tr><td><strong>Waktu</strong></td><td>: {{ $report->waktu_mulai ?: '-' }} &ndash; {{ $report->waktu_selesai ?: 'Selesai' }} WIB</td></tr>
    </table>

    <h2>Daftar Kehadiran</h2>
    @forelse ($report->employees->groupBy('tim') as $tim => $anggota)
        <p style="margin:2px 0;"><strong>Tim {{ $tim }}</strong>: {{ $anggota->pluck('nama')->implode(', ') }}</p>
    @empty
        <p>Tidak ada peserta tercatat.</p>
    @endforelse

    <h2>Metrik Agen (Agent Metrics)</h2>
    <table class="metrics">
        <tr>
            <th>Total Connected</th>
            <th>Total Disconnected</th>
            <th>Total Installed</th>
        </tr>
        <tr>
            <td>{{ number_format($report->total_agent_connected) }}</td>
            <td>{{ number_format($report->total_agent_disconnected) }}</td>
            <td>{{ number_format($report->total_agent_installed) }}</td>
        </tr>
    </table>

    <h2>Summary Activity</h2>
    <ul class="activities">
        @forelse ($report->activities as $activity)
            <li>{{ $activity->deskripsi }}</li>
        @empty
            <li>Belum ada poin aktivitas.</li>
        @endforelse
    </ul>

    @if ($report->catatan)
        <h2>Catatan Tambahan</h2>
        <p style="white-space: pre-line;">{{ $report->catatan }}</p>
    @endif

    <div class="footer">
        Dibuat oleh {{ $report->creator->name ?? '-' }} &middot; Dicetak pada {{ now()->format('d/m/Y') }}
    </div>
</body>
</html>
