@extends('layouts.app')

@section('title', 'Data Engineer')

@section('actions')
    <div class="text-sm-end">
        <a href="{{ route('employees.export.excel') }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Ekspor Excel
        </a>
        <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Engineer
        </a>
    </div>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama / email...">
            </div>
            <div class="col-md-3">
                <select name="tim" class="form-select">
                    <option value="">Semua Tim</option>
                    @foreach (['PSI', 'AVIRO', 'Lainnya'] as $tim)
                        <option value="{{ $tim }}" {{ request('tim') === $tim ? 'selected' : '' }}>{{ $tim }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100"><i class="bi bi-search"></i> Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jabatan</th>
                        <th>Tim</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->nama }}</td>
                            <td>{{ $employee->email ?: '-' }}</td>
                            <td>{{ $employee->jabatan ?: '-' }}</td>
                            <td><span class="badge text-bg-info">{{ $employee->tim }}</span></td>
                            <td>
                                @if ($employee->status === 'aktif')
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline form-delete" data-item-name="{{ $employee->nama }}">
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
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data Engineer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $employees->links() }}
    </div>
</div>

@endsection
