@extends('layouts.app')

@section('title', 'Login Admin - PPLG SMKN 4 Tasikmalaya')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-custom p-4 p-md-5">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 mb-3 align-self-start">
                    Akses Pengelola • SMKN 4 Tasikmalaya
                </span>
                <h3 class="fw-bold mb-1">Login Admin</h3>
                <p class="text-secondary small mb-4">Masuk untuk mengaktifkan fitur tambah data guru &amp; mata pelajaran.</p>

                @if($errors->any())
                    <div class="alert alert-danger small">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-medium">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="admin" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold py-2">Masuk sebagai Admin</button>
                        <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Data Guru</a>
                    </div>
                </form>

                <div class="mt-4 pt-3 border-top small text-secondary">
                    Default demo: <code>admin</code> / <code>admin123</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection