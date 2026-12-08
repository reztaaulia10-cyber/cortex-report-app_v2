@extends('layouts.app')

@section('title', 'Edit Akun Login')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('users._form', ['user' => $user])

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-danger">Batal</a>
        </form>
    </div>
</div>
@endsection
