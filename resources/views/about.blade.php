@extends('layouts.app')

@section('title', 'About / Profil - PPLG SMKN 4 Tasikmalaya')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom p-4 p-md-5">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 mb-3 align-self-start">
                    Profil Pembuat &amp; Proyek ASAS
                </span>
                <h2 class="fw-bold mb-2">{{ $profil['nama'] }}</h2>
                <p class="text-secondary mb-4">{{ $profil['kelas'] }} — {{ $profil['sekolah'] }}</p>

                <p class="mb-4">{{ $profil['bio'] }}</p>

                <div class="row g-3 border-top pt-4">
                    <div class="col-sm-6">
                        <div class="small text-secondary">GitHub</div>
                        <div class="fw-semibold">{{ $profil['github'] }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-secondary">Email</div>
                        <div class="fw-semibold">{{ $profil['email'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection