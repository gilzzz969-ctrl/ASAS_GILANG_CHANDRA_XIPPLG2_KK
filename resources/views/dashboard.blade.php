@extends('layouts.app')

@section('title', 'Dashboard - PPLG SMKN 4 Tasikmalaya')

@section('content')
<div class="container my-5">
    <div class="hero-section mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary fw-semibold px-3 py-2 mb-3">
                    Kompetensi Keahlian • SMKN 4 Tasikmalaya
                </span>
                <h1 class="display-6 fw-bold mb-3">
                    Pengembangan Perangkat Lunak dan Gim (PPLG)
                </h1>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.9);">
                    Mencetak talenta digital unggul di bidang rekayasa perangkat lunak, pengembangan aplikasi web, mobile, basis data, serta produksi gim interaktif di SMKN 4 Tasikmalaya.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('guru.index') }}" class="btn btn-light text-primary fw-semibold px-4 py-2">
                        Lihat Daftar Pengajar &rarr;
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                    <div class="small text-secondary fw-semibold mb-1">SMKN 4 Tasikmalaya</div>
                    <div class="fw-bold fs-5 text-primary mb-3">Rekapitulasi PPLG</div>
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="fs-4 fw-bold text-dark">{{ $totalGuru }}</div>
                                <div class="small text-secondary">Guru Produktif</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="fs-4 fw-bold text-dark">{{ $totalMapel }}</div>
                                <div class="small text-secondary">Mata Pelajaran</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <div class="card card-custom p-4 p-md-5 h-100">
                <h4 class="fw-bold text-primary mb-3">Profil Singkat Jurusan</h4>
                <p class="text-secondary mb-3">
                    Jurusan PPLG di <strong>SMKN 4 Tasikmalaya</strong> membekali peserta didik dengan keterampilan analisis kebutuhan sistem, perancangan antarmuka pengguna (UI/UX), pemrograman terstruktur dan berorientasi objek, manajemen basis data relasional, hingga pengembangan gim interaktif.
                </p>
                <p class="text-secondary mb-0">
                    Lulusan PPLG dipersiapkan untuk berkarier sebagai <strong>Fullstack Web Developer</strong>, <strong>Mobile App Developer</strong>, <strong>Game Developer</strong>, <strong>Database Administrator</strong>, maupun melanjutkan pendidikan tinggi di bidang informatika.
                </p>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card fokus-card p-4 p-md-5 h-100">
                <h4 class="fw-bold mb-3">Fokus Kompetensi</h4>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li>Pemrograman Web &amp; Perangkat Bergerak</li>
                    <li>Perancangan &amp; Administrasi Basis Data</li>
                    <li>Pemrograman Berorientasi Objek (PBO)</li>
                    <li>Desain UI/UX &amp; Prototyping</li>
                    <li>Pengembangan Gim (Game Development)</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Fasilitas &amp; Laboratorium Praktik</h4>
        <p class="text-secondary small mb-0">Sarana pembelajaran praktik siswa PPLG SMKN 4 Tasikmalaya</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <span class="badge bg-primary-subtle text-primary align-self-start px-3 py-2 mb-3">LAB 01</span>
                <h6 class="fw-bold mb-2">Lab Pemrograman Web &amp; Mobile</h6>
                <p class="text-secondary small mb-0">Praktik pengembangan aplikasi web modern, backend API, dan aplikasi perangkat bergerak.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <span class="badge bg-success-subtle text-success align-self-start px-3 py-2 mb-3">LAB 02</span>
                <h6 class="fw-bold mb-2">Lab Basis Data &amp; Rekayasa Sistem</h6>
                <p class="text-secondary small mb-0">Perancangan ERD, normalisasi, administrasi MySQL, dan pemodelan perangkat lunak.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <span class="badge bg-warning-subtle text-warning-emphasis align-self-start px-3 py-2 mb-3">LAB 03</span>
                <h6 class="fw-bold mb-2">Lab Multimedia, UI/UX &amp; Gim</h6>
                <p class="text-secondary small mb-0">Perancangan aset visual, antarmuka aplikasi interaktif, dan pengembangan gim.</p>
            </div>
        </div>
    </div>

    @if($mapels->isNotEmpty())
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Mata Pelajaran Produktif PPLG</h4>
        </div>
        <div class="row g-4">
            @foreach($mapels as $m)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary-subtle text-primary">Mapel #{{ $m->id_mapel }}</span>
                            <span class="small text-secondary">{{ $m->gurus_count }} Guru</span>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $m->nama_mapel }}</h5>
                        <a href="{{ route('guru.index', ['mapel' => $m->id_mapel]) }}" class="small fw-semibold text-decoration-none">
                            Lihat guru pengampu &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection