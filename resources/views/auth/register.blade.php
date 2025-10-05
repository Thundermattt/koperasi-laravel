@extends('layouts.app')

@section('content')
<div class="col-md-6 mx-auto mt-4">
    <h3>Register</h3>

    {{-- Tampilkan error global --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/register') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama_user" value="{{ old('nama_user') }}" class="form-control @error('nama_user') is-invalid @enderror" required>
            @error('nama_user')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="level" class="form-label">Level</label>
            <select name="level" id="level" class="form-select @error('level') is-invalid @enderror" required>
                <option value="">-- Pilih Level --</option>
                @foreach ($levels as $lvl)
                    <option value="{{ $lvl->id_level }}" {{ old('level') == $lvl->id_level ? 'selected' : '' }}>
                        {{ $lvl->level }}
                    </option>
                @endforeach
            </select>
            @error('level')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-success">Register</button>
        <a href="{{ url('/login') }}" class="btn btn-link">Kembali</a>
    </form>
</div>
@endsection
