@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Dashboard</h3>
    <p>Selamat datang, {{ session('user')->nama_user }}! Anda login sebagai <strong>{{ session('level') }}</strong>.</p>
</div>
@endsection
