@extends('layouts.app')

@section('title', 'Summary Report' . (request('ring') ? ' — Ring ' . request('ring') : ''))

@section('actions')
    <div class="text-sm-end">
        <a href="{{ route('reports.export.excel', request()->query()) }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Ekspor Excel
        </a>
        <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Report
        </a>
    </div>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul report...">
            </div>
            <div class="col-md-2">
                <select name="ring" class="form-select">
                    <option value="">Semua Ring</option>
                    @foreach (['R1', 'R2', 'R3'] as $ring)
                        <option value="{{ $ring }}" {{ request('ring') === $ring ? 'selected' : '' }}>{{ $ring }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" title="Dari tanggal">
            </div>
            <div class="col-md-2">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" title="Sampai tanggal">
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Ring</th>
                        <th>Judul</th>
                        <th>Engineer</th>
                        <th>Installed</th>
                        <th>Dibuat Oleh</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>{{ $report->tanggal->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-primary ring-badge">{{ $report->ring }}</span></td>
                            <td>{{ $report->judul }}</td>
                            <td>{{ $report->employees->count() }} orang</td>
                            <td>{{ number_format($report->total_agent_installed) }}</td>
                            <td>{{ $report->creator->name ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('reports.export.pdf', $report) }}" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('reports.destroy', $report) }}" method="POST" class="d-inline form-delete" data-item-name="{{ $report->judul }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada summary report.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $reports->links() }}
    </div>
</div>

@endsection