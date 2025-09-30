@extends('layout.app')

@section('content')
<h1>Daftar Pengguna</h1>

<table>
    <head>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Kelas</th>
        </tr>
    </head>

    <body>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->nama }}</td>
            <td>{{ $user->nim }}</td>
            <td>{{ $user->nama_kelas }}</td>
        </tr>
        @endforeach
    </body>
</table>

@endsection