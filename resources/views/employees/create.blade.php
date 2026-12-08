@extends('layouts.app')

@section('title', 'Tambah Engineer')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('employees.store') }}">
            @csrf
            @include('employees._form')

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Batal</a>
        </form>
    </div>
</div>
@endsection
