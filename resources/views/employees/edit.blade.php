@extends('layouts.app')

@section('title', 'Edit Engineer')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')
            @include('employees._form', ['employee' => $employee])

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Batal</a>
        </form>
    </div>
</div>
@endsection
