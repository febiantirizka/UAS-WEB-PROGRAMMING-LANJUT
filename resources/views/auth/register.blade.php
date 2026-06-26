@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Register</h4>
    </div>

    <div class="card-body">

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-success">
                Daftar
            </button>

            <a href="/login"
               class="btn btn-secondary">
                Kembali Login
            </a>

        </form>

    </div>
</div>

@endsection