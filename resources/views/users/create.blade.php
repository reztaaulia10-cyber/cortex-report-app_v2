@extends('layouts.app')

@section('title', 'Tambah Akun Login')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            @include('users._form')

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-danger">Batal</a>
        </form>
    </div>
</div>
@endsection
