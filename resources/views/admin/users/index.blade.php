@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <h4 class="fw-bold mb-4">Manajemen Pengguna</h4>
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <table class="table table-hover">
            <thead class="table-light"><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
            <tbody>
                @foreach($users as $index => $u)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge bg-primary">{{ $u->role }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection