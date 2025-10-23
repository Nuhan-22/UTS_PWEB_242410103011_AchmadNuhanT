@extends('layouts.app')

@section('title', 'Pengelolaan')

@section('content')
<h2>Daftar Data</h2>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
        <tr>
            <td>{{ $item['nama'] }}</td>
            <td>{{ $item['email'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
