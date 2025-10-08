@extends('layouts.app')
@section('content')
<h1>Daftar Pengguna</h1>
<table>
    <thead>
        <tr>
            <td>ID</td>
            <td>Nama</td>
            <td>NPM</td>
            <td>Kelas</td>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>{{ $user->id }}</tr>
        <tr>{{ $user->nama }}</tr>
        <tr>{{ $user->nim }}</tr>
        <tr>{{ $user->nama_kelas }}</tr>
        @endforeach
    </tbody>
</table>
@endsection