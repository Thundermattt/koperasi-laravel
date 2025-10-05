@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar User Account</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h3>Data Manager</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama User</th>
                <th>Username</th>
                <th>Level</th>
            </tr>
        </thead>
        <tbody>
            @foreach($managers as $m)
                <tr>
                    <td>{{ $m->id_user }}</td>
                    <td>{{ $m->nama_user }}</td>
                    <td>{{ $m->username }}</td>
                    <td>{{ $m->level }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Data Petugas</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama User</th>
                <th>Username</th>
                <th>Level</th>
            </tr>
        </thead>
        <tbody>
            @foreach($petugas as $p)
                <tr>
                    <td>{{ $p->id_user }}</td>
                    <td>{{ $p->nama_user }}</td>
                    <td>{{ $p->username }}</td>
                    <td>{{ $p->level }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
