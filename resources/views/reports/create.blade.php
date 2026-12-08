@extends('layouts.app')

@section('title', 'Tambah Summary Report')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('reports.store') }}">
            @csrf
            @include('reports._form', ['employees' => $employees])

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Report</button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Batal</a>
        </form>
    </div>
</div>
@endsection
