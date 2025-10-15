@extends('layouts.app')

@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 2rem auto;
    }
    h1 {
        font-family: "Georgia", serif;
        color: #6b4f2c;
        text-align: center;
        margin-bottom: 1.5rem;
        font-size: 1.6rem;
    }
    .form-card {
        background: #fff;
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #444;
        margin-bottom: 0.4rem;
        display: block;
    }
    input, select {
        width: 100%;
        padding: 0.7rem;
        border: 1.8px solid #ddd;
        border-radius: 6px;
        margin-bottom: 1rem;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }
    input:focus, select:focus {
        border-color: #6b4f2c;
        outline: none;
    }
    .btn-submit {
        width: 100%;
        padding: 0.8rem;
        background: #6b4f2c;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-submit:hover {
        background: #523a20;
    }
    .error-message {
        color: #d32f2f;
        font-size: 0.85rem;
        margin-top: -0.5rem;
        margin-bottom: 1rem;
    }

    .user-table {
        width: 100%;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e5e5e5;
    }

    .user-table thead {
        background: #6b4f2c;
        color: #fff;
    }

    .user-table th,
    .user-table td {
        padding: 0.85rem 1rem;
        text-align: left;
        font-size: 0.95rem;
    }

    .user-table tbody tr:nth-child(even) {
        background: #fafafa;
    }

    .user-table tbody tr:hover {
        background: #f3f0eb;
    }

    .badge {
        display: inline-block;
        padding: 0.35rem 0.7rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-id {
        background: #6b4f2c;
        color: #fff;
    }

    .badge-kelas {
        background: #d4c2a8;
        color: #444;
    }
</style>

<div class="container">
    <h1>Daftar Pengguna</h1>
    
    <table class="user-table">
        <thead>
            <tr>
                <td>ID</td>
                <td>Nama</td>
                <td>NIM</td>
                <td>Kelas</td>
                <td>Aksi</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td><span class="badge badge-id">#{{ $user->id }}</span></td>
                    <td>{{ $user->nama }}</td>
                    <td>{{ $user->nim }}</td>
                    <td><span class="badge badge-kelas">{{ $user->nama_kelas }}</span></td>
                    <td>
    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
    <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
            Delete
        </button>
    </form>
</td>

                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
