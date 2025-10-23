@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<h2>Profile Pengguna</h2>
<p>Nama pengguna: <strong>{{ $username ?? 'Guest' }}</strong></p>
<p>Terima kasih telah menggunakan aplikasi ini!</p>
@endsection
