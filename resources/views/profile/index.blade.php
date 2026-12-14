@extends('layouts.app')

@section('title', 'Resa Komara Akbari — Profil | Nocturne Notes')

@section('body_class', 'profile-revamp')

@section('content')
<div class="container">

    {{-- ================================================================
         HERO — Profil
         ================================================================ --}}
    <section class="nocturne-card p-4 p-lg-5 mb-4">
        <div class="row g-4 align-items-center">
            {{-- Portrait --}}
            <div class="col-8 col-sm-6 col-md-4 col-lg-3 mx-auto mx-md-0">
                <div class="profile-portrait-frame">
                    <img src="{{ asset('img/profile-resa.png') }}" alt="Resa Komara Akbari">
                    <div class="profile-portrait-badge">
                        <span class="badge rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2"
                              style="background-color: rgba(24, 28, 36, 0.92); border: 1px solid var(--nocturne-border); color: #f1f5f9;">
                            <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                            Full Stack Developer
                        </span>
                    </div>
                </div>
            </div>

            {{-- Profile Details --}}
            <div class="col-md-8 col-lg-9">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge-accent-soft d-inline-flex align-items-center gap-1">
                        <i class="bi bi-code-slash"></i> Full Stack Developer
                    </span>
                    <span class="badge-nocturne d-inline-flex align-items-center gap-1">
                        <i class="bi bi-mortarboard"></i> S1 Teknik Informatika
                    </span>
                    <span class="badge-nocturne d-inline-flex align-items-center gap-1">
                        <i class="bi bi-at"></i> StepMe
                    </span>
                </div>

                <h1 class="display-5 fw-bold mb-3">Resa Komara Akbari</h1>
                <p class="fs-6 mb-4" style="color: var(--nocturne-text-body); max-width: 68ch;">
                    Full stack developer dengan latar Teknik Informatika dan fondasi kuat di pengembangan perangkat lunak — membangun aplikasi web yang rapi dan fungsional menggunakan <strong class="text-light">Laravel</strong>, PHP, dan JavaScript.
                </p>

                {{-- Highlight Meta Pills --}}
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge-nocturne d-inline-flex align-items-center gap-2">
                        <i class="bi bi-award text-info"></i>
                        <span><strong class="text-light">IPK 3.12</strong> — UNIKOM</span>
                    </span>
                    <span class="badge-nocturne d-inline-flex align-items-center gap-2">
                        <i class="bi bi-patch-check text-primary"></i>
                        <span><strong class="text-light">Junior Web Programmer</strong> BNSP</span>
                    </span>
                    <span class="badge-nocturne d-inline-flex align-items-center gap-2">
                        <i class="bi bi-briefcase text-secondary"></i>
                        <span><strong class="text-light">PT Visi Teguh Kreatif</strong> 2025–kini</span>
                    </span>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-nocturne-primary px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2"
                       href="https://www.linkedin.com/in/resakomaraakbari/" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-linkedin"></i> LinkedIn
                    </a>
                    <a class="btn btn-nocturne-outline px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2"
                       href="https://github.com/resakastepme" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-github"></i> GitHub
                    </a>
                    <a class="btn btn-nocturne-outline px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2"
                       href="https://www.instagram.com/30.29.04.127.0.0.1" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-instagram"></i> Instagram
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         BODY — Sidebar + Konten utama
         ================================================================ --}}
    <div class="row g-4">

        {{-- ============ SIDEBAR ============ --}}
        <aside class="col-lg-4 d-flex flex-column gap-4">

            {{-- Kontak & Tautan --}}
            <section class="nocturne-card p-4">
                <h2 class="section-eyebrow mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-link-45deg text-primary fs-6"></i> KONTAK &amp; TAUTAN
                </h2>
                <div class="d-flex flex-column gap-2">
                    <a class="nocturne-subcard p-3 text-decoration-none d-flex align-items-center justify-content-between"
                       href="https://www.linkedin.com/in/resakomaraakbari/" target="_blank" rel="noopener noreferrer">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 p-2" style="background-color: rgba(99, 102, 241, 0.12); color: #818cf8;">
                                <i class="bi bi-linkedin fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold text-light small">LinkedIn</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">in/resakomaraakbari</div>
                            </div>
                        </div>
                        <i class="bi bi-arrow-up-right text-secondary"></i>
                    </a>
                    <a class="nocturne-subcard p-3 text-decoration-none d-flex align-items-center justify-content-between"
                       href="https://github.com/resakastepme" target="_blank" rel="noopener noreferrer">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 p-2" style="background-color: rgba(255, 255, 255, 0.06); color: #cbd5e1;">
                                <i class="bi bi-github fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold text-light small">GitHub</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">resakastepme</div>
                            </div>
                        </div>
                        <i class="bi bi-arrow-up-right text-secondary"></i>
                    </a>
                    <a class="nocturne-subcard p-3 text-decoration-none d-flex align-items-center justify-content-between"
                       href="https://www.instagram.com/30.29.04.127.0.0.1" target="_blank" rel="noopener noreferrer">
                        <div class="d-flex align-items-center gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 p-2" style="background-color: rgba(236, 72, 153, 0.12); color: #f472b6;">
                                <i class="bi bi-instagram fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold text-light small">Instagram</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">@30.29.04.127.0.0.1</div>
                            </div>
                        </div>
                        <i class="bi bi-arrow-up-right text-secondary"></i>
                    </a>
                </div>
            </section>

            {{-- Keterampilan --}}
            <section class="nocturne-card p-4">
                <h2 class="section-eyebrow mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-stars text-primary fs-6"></i> KETERAMPILAN
                </h2>
                {{-- Pemrograman & Web --}}
                <div class="mb-4">
                    <div class="small fw-semibold text-secondary mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-braces"></i> Pemrograman &amp; Web
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge-nocturne"><i class="bi bi-filetype-html me-1 text-warning"></i>HTML5</span>
                        <span class="badge-nocturne"><i class="bi bi-filetype-css me-1 text-info"></i>CSS</span>
                        <span class="badge-nocturne"><i class="bi bi-filetype-js me-1 text-warning"></i>JavaScript</span>
                        <span class="badge-nocturne"><i class="bi bi-filetype-php me-1 text-primary"></i>PHP</span>
                        <span class="badge-nocturne"><i class="bi bi-cup-hot me-1 text-danger"></i>Java</span>
                        <span class="badge-nocturne"><i class="bi bi-layers me-1 text-danger"></i>Laravel</span>
                        <span class="badge-nocturne"><i class="bi bi-bootstrap me-1 text-primary"></i>Bootstrap</span>
                        <span class="badge-nocturne"><i class="bi bi-database me-1 text-info"></i>MySQL</span>
                        <span class="badge-nocturne"><i class="bi bi-fire me-1 text-warning"></i>Firebase</span>
                        <span class="badge-nocturne"><i class="bi bi-android2 me-1 text-success"></i>Android Studio</span>
                    </div>
                </div>
                {{-- Sistem & Jaringan --}}
                <div class="mb-4">
                    <div class="small fw-semibold text-secondary mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-hdd-network"></i> Sistem &amp; Jaringan
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge-nocturne"><i class="bi bi-terminal me-1 text-light"></i>Linux</span>
                        <span class="badge-nocturne"><i class="bi bi-router me-1 text-info"></i>Networking</span>
                        <span class="badge-nocturne"><i class="bi bi-pc-display me-1 text-secondary"></i>Merakit Komputer</span>
                        <span class="badge-nocturne"><i class="bi bi-gear me-1 text-secondary"></i>Instalasi Komputer</span>
                        <span class="badge-nocturne"><i class="bi bi-file-earmark-spreadsheet me-1 text-primary"></i>Microsoft Office</span>
                    </div>
                </div>
                {{-- Desain & Multimedia --}}
                <div>
                    <div class="small fw-semibold text-secondary mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-palette"></i> Desain &amp; Multimedia
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge-nocturne"><i class="bi bi-image me-1 text-info"></i>Adobe Photoshop</span>
                        <span class="badge-nocturne"><i class="bi bi-film me-1 text-primary"></i>Adobe Premiere Pro</span>
                        <span class="badge-nocturne"><i class="bi bi-magic me-1 text-primary"></i>Adobe After Effect</span>
                    </div>
                </div>
            </section>

            {{-- Bahasa --}}
            <section class="nocturne-card p-4">
                <h2 class="section-eyebrow mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-translate text-primary fs-6"></i> BAHASA
                </h2>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold text-light">Bahasa Indonesia</span>
                        <span class="small text-secondary">Penutur Asli</span>
                    </div>
                    <div class="progress nocturne-progress" role="progressbar" aria-label="Bahasa Indonesia" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold text-light">Bahasa Inggris</span>
                        <span class="small text-secondary">Menengah · skor 497</span>
                    </div>
                    <div class="progress nocturne-progress" role="progressbar" aria-label="Bahasa Inggris" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: 65%"></div>
                    </div>
                </div>
            </section>
        </aside>

        {{-- ============ KONTEN UTAMA ============ --}}
        <div class="col-lg-8 d-flex flex-column gap-4">

            {{-- #01 Tentang Saya --}}
            <section class="nocturne-card p-4 p-lg-5">
                <div class="section-eyebrow mb-1">#01 — PROFIL SINGKAT</div>
                <h2 class="h4 fw-bold mb-3">Tentang Saya</h2>
                <p class="mb-3">
                    Seorang <strong class="text-light">Sarjana Teknik Informatika</strong> lulusan Universitas Komputer Indonesia. Saya memiliki fondasi yang kuat dalam pengembangan perangkat lunak — terbiasa dengan <strong class="text-light">PHP</strong>, <strong class="text-light">JavaScript</strong>, dan <strong class="text-light">Java</strong>, serta membangun aplikasi web menggunakan framework <strong class="text-light">Laravel</strong>.
                </p>
                <p class="mb-0 text-secondary">
                    Saya menjunjung cara berpikir kritis, kemampuan memecahkan masalah, kecepatan beradaptasi dengan hal baru, dan ketekunan dalam menuntaskan pekerjaan. Saya terus berkontribusi dan bertumbuh di dunia teknologi profesional.
                </p>
            </section>

            {{-- #02 Pengalaman --}}
            <section class="nocturne-card p-4 p-lg-5">
                <div class="section-eyebrow mb-1">#02 — PERJALANAN KERJA</div>
                <h2 class="h4 fw-bold mb-4">Pengalaman</h2>
                <div class="timeline-list d-flex flex-column gap-4">
                    <article class="timeline-item">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                            <h3 class="h6 fw-bold mb-0">PT Visi Teguh Kreatif</h3>
                            <span class="small text-secondary">2025 – Saat ini</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge-accent-soft">Full Stack Developer</span>
                            <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background-color: rgba(34, 197, 94, 0.14); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; font-size: 0.72rem;">
                                <span class="rounded-circle bg-success d-inline-block" style="width: 6px; height: 6px;"></span> Saat ini
                            </span>
                        </div>
                        <p class="small text-secondary mb-0">
                            Membangun dan mengembangkan website khusus esports
                             {{-- — seperti Mobile Legends (MLBB), PUBG Mobile (PUBGM), dan lainnya. --}}
                        </p>
                    </article>
                    <article class="timeline-item">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                            <h3 class="h6 fw-bold mb-0">PT Telekomunikasi Indonesia Tbk.</h3>
                            <span class="small text-secondary">Agu 2023 – Okt 2023</span>
                        </div>
                        <div class="mb-2">
                            <span class="badge-nocturne">Magang</span>
                        </div>
                        <p class="small text-secondary mb-0">
                            Access Data Validation &amp; Inventory Management.
                        </p>
                    </article>
                    <article class="timeline-item">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                            <h3 class="h6 fw-bold mb-0">PT Ardan Group</h3>
                            <span class="small text-secondary">Jan 2018 – Mar 2018</span>
                        </div>
                        <div class="mb-2">
                            <span class="badge-nocturne">Magang</span>
                        </div>
                        <p class="small text-secondary mb-0">
                            Maintenance Server.
                        </p>
                    </article>
                </div>
            </section>

            {{-- #03 Pendidikan --}}
            <section class="nocturne-card p-4 p-lg-5">
                <div class="section-eyebrow mb-1">#03 — LATAR AKADEMIK</div>
                <h2 class="h4 fw-bold mb-4">Pendidikan</h2>
                <div class="timeline-list d-flex flex-column gap-4">
                    <article class="timeline-item">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                            <h3 class="h6 fw-bold mb-0">Universitas Komputer Indonesia</h3>
                            <span class="small text-secondary">2020 – 2024</span>
                        </div>
                        <p class="small text-secondary mb-2">
                            Fakultas Teknik dan Ilmu Komputer · Sarjana Teknik Informatika
                        </p>
                        <span class="badge-accent-soft d-inline-flex align-items-center gap-1">
                            <i class="bi bi-mortarboard-fill"></i> IPK 3.12
                        </span>
                    </article>
                    <article class="timeline-item">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                            <h3 class="h6 fw-bold mb-0">SMKN 2 Bandung</h3>
                            <span class="small text-secondary">2016 – 2019</span>
                        </div>
                        <p class="small text-secondary mb-0">
                            Teknologi Informasi dan Komunikasi · Teknik Komputer dan Jaringan (TKJ)
                        </p>
                    </article>
                </div>
            </section>

            {{-- #04 Sertifikasi --}}
            <section class="nocturne-card p-4 p-lg-5">
                <div class="section-eyebrow mb-1">#04 — PENGAKUAN KOMPETENSI</div>
                <h2 class="h4 fw-bold mb-4">Sertifikasi</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="nocturne-subcard p-3 h-100">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-3 p-2 mb-3" style="background-color: rgba(99, 102, 241, 0.14); color: #818cf8;">
                                <i class="bi bi-patch-check-fill fs-5"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-1">Junior Web Programmer</h3>
                            <p class="small text-secondary mb-2">Badan Nasional Sertifikasi Profesi (BNSP)</p>
                            <div class="small text-secondary d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar3"></i> Sep 2024 – Sep 2027
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="nocturne-subcard p-3 h-100">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-3 p-2 mb-3" style="background-color: rgba(20, 184, 166, 0.14); color: #2dd4bf;">
                                <i class="bi bi-translate fs-5"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-1">English Proficiency Test</h3>
                            <p class="small text-secondary mb-2">Unikom Language Center · Skor 497</p>
                            <div class="small text-secondary d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar3"></i> Sep 2024 – Des 2025
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- #05 Proyek --}}
            <section class="nocturne-card p-4 p-lg-5">
                <div class="section-eyebrow mb-1">#05 — KARYA</div>
                <h2 class="h4 fw-bold mb-4">Proyek</h2>
                <div class="row g-3">
                    {{-- Shielded with AI Assistant --}}
                    <div class="col-md-6">
                        <div class="nocturne-subcard p-3 p-md-4 h-100 d-flex align-items-start gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 p-2 flex-shrink-0" style="background-color: rgba(99, 102, 241, 0.14); color: #818cf8;">
                                <i class="bi bi-shield-check fs-4"></i>
                            </span>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h3 class="h6 fw-bold mb-0">Shielded with AI Assistant</h3>
                                    <span class="badge-accent-soft">Chrome Extension</span>
                                </div>
                                <p class="small text-secondary mb-0">
                                    Ekstensi peramban Chrome yang memanfaatkan asisten berbasis AI.
                                </p>
                            </div>
                        </div>
                    </div>
                    {{-- Review Valins --}}
                    <div class="col-md-6">
                        <div class="nocturne-subcard p-3 p-md-4 h-100 d-flex align-items-start gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 p-2 flex-shrink-0" style="background-color: rgba(99, 102, 241, 0.14); color: #818cf8;">
                                <i class="bi bi-shield-check fs-4"></i>
                            </span>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h3 class="h6 fw-bold mb-0">Review Valins</h3>
                                    <span class="badge-accent-soft">Web Based Application</span>
                                </div>
                                <p class="small text-secondary mb-0">
                                    Aplikasi berbasis web untuk mengelola dan meninjau ulasan produk Valins.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Callout Ruang Sunyi --}}
            {{-- <div class="nocturne-card px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small text-secondary d-flex align-items-center gap-2">
                    <i class="bi bi-moon-stars text-primary"></i>
                    <span>Bagian dari <strong class="text-light">Ruang Sunyi</strong></span>
                </div>
                <a class="small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1"
                   href="{{ route('linimasa.index') }}" style="color: var(--nocturne-accent-soft);">
                    Menuju Linimasa Publik <i class="bi bi-arrow-right"></i>
                </a>
            </div> --}}
        </div>
    </div>
</div>
@endsection
