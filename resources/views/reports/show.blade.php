@extends('layouts.app')

@section('title', 'Detail Summary Report')

@section('actions')
    <div class="text-sm-end">
        <a href="{{ route('reports.export.pdf', $report) }}" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-file-earmark-pdf"></i> Ekspor PDF
        </a>
        <a href="{{ route('reports.edit', $report) }}" class="btn btn-outline-warning btn-sm">
            <i class="bi bi-pencil-square"></i> Edit
        </a>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">
           <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">
            {{ $report->judul }}
            <span class="badge text-bg-primary ms-2">{{ $report->ring }}</span>
        </h4>
    </div>
    <div class="card-body">

        <h6><i class="bi bi-calendar-event"></i> Waktu Pelaksanaan</h6>
        <p class="mb-1">Hari/Tanggal: <strong>{{ $report->tanggal->translatedFormat('l, j F Y') }}</strong></p>
        <p>Waktu: <strong>{{ $report->waktu_mulai ?: '-' }} &ndash; {{ $report->waktu_selesai ?: 'Selesai' }} WIB</strong></p>

        <hr>

        <h6><i class="bi bi-people"></i> Daftar Kehadiran</h6>
        @forelse ($report->employees->groupBy('tim') as $tim => $anggota)
            <p class="mb-2">Tim {{ $tim }}: {{ $anggota->pluck('nama')->implode(', ') }}</p>
        @empty
            <p class="text-muted">Tidak ada peserta tercatat.</p>
        @endforelse

        <hr>

        <h6><i class="bi bi-hdd-network"></i> Metrik Agen</h6>
        <div class="row mb-3">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card mb-0">
                    <div class="card-body px-3 py-3 d-flex align-items-center">
                        <div class="stats-icon blue me-3">
                            <center><i class="bi bi-wifi"></i></center></div>
                        <div>
                            <h6 class="text-muted font-semibold mb-1">Total Connected</h6>
                            <h5 class="font-extrabold mb-0">{{ number_format($report->total_agent_connected) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card mb-0">
                    <div class="card-body px-3 py-3 d-flex align-items-center">
                        <div class="stats-icon grey me-3">
                            <center>
                                <i class="bi bi-wifi-off"></i>
                            </center>
                            </div>
                        <div>
                            <h6 class="text-muted font-semibold mb-1">Total Disconnected</h6>
                            <h5 class="font-extrabold mb-0">{{ number_format($report->total_agent_disconnected) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-0">
                    <div class="card-body px-3 py-3 d-flex align-items-center">
                        <div class="stats-icon red me-3">
                            <center><i class="bi bi-cpu-fill"></i></center></div>
                        <div>
                            <h6 class="text-muted font-semibold mb-1">Total Installed</h6>
                            <h5 class="font-extrabold mb-0">{{ number_format($report->total_agent_installed) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <h6><i class="bi bi-list-check"></i> Summary Activity</h6>
        <ul class="activity-list">
            @forelse ($report->activities as $activity)
                <li>{{ $activity->deskripsi }}</li>
            @empty
                <li class="text-muted">Belum ada poin aktivitas.</li>
            @endforelse
        </ul>

        @if ($report->catatan)
            <hr>
            <h6><i class="bi bi-journal-text"></i> Catatan Tambahan</h6>
            <p style="white-space: pre-line;">{{ $report->catatan }}</p>
        @endif

        <hr>
        <p class="text-muted small mb-0">
            Dibuat oleh {{ $report->creator->name ?? '-' }} &middot; {{ $report->created_at->format('d/m/Y') }}
        </p>
    </div>
</div>

@endsection
