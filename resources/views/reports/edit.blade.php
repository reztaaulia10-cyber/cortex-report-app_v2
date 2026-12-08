@extends('layouts.app')

@section('title', 'Edit Summary Report')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('reports.update', $report) }}">
            @csrf
            @method('PUT')
            @include('reports._form', ['report' => $report, 'employees' => $employees])

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
