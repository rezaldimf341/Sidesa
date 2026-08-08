<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - {{ \App\Models\DesaProfil::current()->nama_desa }}</title>

    <!-- Bootstrap (grid & utilities saja) & Icons & Chart.js -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    @if(\App\Models\DesaProfil::current()->logo ?? false)
    <link rel="icon" href="{{ asset('storage/'.\App\Models\DesaProfil::current()->logo) }}">
    @endif

    <style>
        /*
            IDENTITAS BARU
            --------------
            Konsep: "Buku Kas Desa" — situs transparansi desa yang terasa seperti
            arsip resmi desa yang rapi, bukan dashboard SaaS generik.
            - Fraunces  : judul, karakter hangat, sedikit "tulisan tangan resmi"
            - Inter     : teks & UI, jernih dan netral
            - JetBrains Mono : semua angka/data (APBDes, statistik) — kesan buku kas/akuntansi
            - Aksen "stempel" merah tanah liat pada kartu keuangan = elemen tanda tangan/ciri khas
        */
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap');

        :root {
            --ink: #1c2b22;
            --ink-soft: #56685c;
            --paper: #f6f4ec;
            --paper-raised: #ffffff;
            --sawah: #2f5233;
            --sawah-dark: #16281b;
            --sawah-light: #6b9b6e;
            --lumbung: #b8863b;
            --lumbung-light: #e2b96b;
            --tanah: #a8543f;
            --langit: #35586b;
            --line: rgba(28,43,34,0.12);
            --radius: 16px;
            --radius-sm: 10px;
            --shadow-sm: 0 2px 10px rgba(28,43,34,0.06);
            --shadow-md: 0 16px 40px rgba(28,43,34,0.12);
            --font-display: 'Fraunces', serif;
            --font-body: 'Inter', sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background: var(--paper);
            color: var(--ink);
            overflow-x: hidden;
        }

        h1, h2, h3, .display-font { font-family: var(--font-display); }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #e7e3d6; }
        ::-webkit-scrollbar-thumb { background: var(--sawah); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--sawah-dark); }

        html { scroll-behavior: smooth; }

        a:focus-visible, button:focus-visible, .nav-link:focus-visible {
            outline: 2px solid var(--lumbung);
            outline-offset: 3px;
        }

        /* --- Navbar --- */
        .navbar {
            background: rgba(246, 244, 236, 0.9) !important;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
            padding: 0.7rem 0;
        }

        .navbar-brand {
            font-family: var(--font-display);
            font-weight: 700;
            color: var(--ink) !important;
            font-size: 1.25rem;
            letter-spacing: -0.2px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand .brand-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 10px;
            background: #fff;
            padding: 3px;
            border: 1px solid var(--line);
        }

        .navbar-brand i {
            font-size: 1.4rem;
            color: var(--sawah);
            background: rgba(47, 82, 51, 0.08);
            padding: 8px;
            border-radius: 10px;
        }

        .nav-link {
            color: var(--ink-soft) !important;
            font-weight: 600;
            margin: 0 4px;
            padding: 0.5rem 0.9rem;
            border-radius: var(--radius-sm);
            transition: color 0.2s ease, background 0.2s ease;
            position: relative;
            font-size: 0.93rem;
        }

        .nav-link:hover { color: var(--sawah) !important; background: rgba(47, 82, 51, 0.06); }
        .nav-link.active { color: var(--sawah) !important; }
        .nav-link.active::after {
            content: ''; position: absolute; bottom: 3px; left: 0.9rem; right: 0.9rem; height: 2px;
            background: var(--lumbung); border-radius: 2px;
        }

        .btn-login {
            background: transparent;
            color: var(--ink) !important;
            padding: 0.5rem 1.25rem !important;
            border-radius: var(--radius-sm) !important;
            font-weight: 600 !important;
            font-size: 0.88rem !important;
            border: 1.5px solid var(--ink) !important;
            transition: all 0.2s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .btn-login:hover {
            background: var(--sawah) !important;
            border-color: var(--sawah) !important;
            color: #fff !important;
        }

        /* --- Hero --- */
        .hero {
            background: linear-gradient(160deg, var(--sawah-dark) 0%, var(--sawah) 60%, var(--langit) 130%);
            color: var(--paper);
            padding: 6rem 0 0;
            position: relative;
            overflow: hidden;
        }

        /* garis kontur halus, meniru garis sawah bertingkat, bukan blob cahaya generik */
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image: repeating-linear-gradient(
                -35deg,
                rgba(255,255,255,0.05) 0px,
                rgba(255,255,255,0.05) 1px,
                transparent 1px,
                transparent 34px
            );
            pointer-events: none;
        }

        .hero .container { position: relative; z-index: 1; }

        .hero-tag {
            display: inline-flex; align-items: center; gap: 8px;
            font-family: var(--font-mono);
            font-size: 0.78rem; letter-spacing: 0.5px; text-transform: uppercase;
            padding: 0.45rem 1.1rem; border-radius: 50px;
            border: 1px solid rgba(255,255,255,0.28);
            background: rgba(255,255,255,0.06);
            margin-bottom: 1.75rem;
        }

        .hero h1 {
            font-weight: 600;
            font-size: 3.2rem;
            margin-bottom: 1.1rem;
            line-height: 1.14;
        }

        .hero h1 em { font-style: italic; font-weight: 500; color: var(--lumbung-light); }

        .hero .lead {
            font-size: 1.15rem;
            opacity: 0.92;
            margin-bottom: 2.5rem;
            font-weight: 400;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero .btn-paper {
            background: var(--paper); color: var(--sawah-dark); font-weight: 700; border: none;
            padding: 0.85rem 2.1rem; border-radius: var(--radius-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease; font-size: 1rem;
            box-shadow: 0 10px 26px rgba(0,0,0,0.18);
        }

        .hero .btn-paper:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(0,0,0,0.22); color: var(--sawah-dark); }

        .hero .btn-outline-light {
            color: var(--paper); border: 1.5px solid rgba(255,255,255,0.4); font-weight: 600; padding: 0.85rem 1.9rem;
            border-radius: var(--radius-sm); transition: all 0.2s ease; background: transparent;
        }

        .hero .btn-outline-light:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.7); }

        /* Terrace divider — kontur sawah bertingkat, pengganti wave generik */
        .terrace-divider { display: block; width: 100%; line-height: 0; margin-top: 3.5rem; }
        .terrace-divider svg { width: 100%; height: auto; display: block; }

        /* --- Kartu ledger (statistik APBDes) — motif buku kas --- */
        .ledger-card {
            position: relative;
            background: var(--paper-raised);
            border: 1px solid var(--line);
            border-left: 3px dashed var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            padding: 2rem 2rem 2rem 2.25rem;
            height: 100%;
            transition: box-shadow 0.25s ease, transform 0.25s ease;
        }
        .ledger-card:hover { box-shadow: var(--shadow-md); transform: translateY(-4px); }

        .ledger-label {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--ink-soft);
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 0.6rem;
            border-bottom: 1px dashed var(--line);
            margin-bottom: 1rem;
        }

        .ledger-amount {
            font-family: var(--font-mono);
            font-weight: 700;
            font-size: 2.1rem;
            letter-spacing: -0.5px;
            font-variant-numeric: tabular-nums;
        }

        .ledger-note {
            font-size: 0.92rem;
            color: var(--ink-soft);
            margin-top: 0.75rem;
            line-height: 1.6;
        }

        .stempel {
            position: absolute;
            top: 1.4rem;
            right: 1.4rem;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            border: 2px dashed var(--tanah);
            color: var(--tanah);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transform: rotate(-11deg);
            font-family: var(--font-mono);
            font-size: 0.5rem;
            letter-spacing: 0.4px;
            text-align: center;
            line-height: 1.35;
            opacity: 0.8;
        }
        .stempel i { font-size: 0.95rem; margin-bottom: 1px; }

        /* --- Kartu umum (artikel, profil) --- */
        .card-info {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--paper-raised);
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.25s ease, transform 0.25s ease;
            overflow: hidden;
        }

        .card-info:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); }

        .card-info h5 {
            font-weight: 700; color: var(--ink-soft); font-size: 0.92rem; margin-bottom: 0.5rem;
            display: flex; align-items: center; gap: 8px;
        }

        .card-info .icon-wrapper {
            width: 46px; height: 46px; border-radius: var(--radius-sm); display: flex; align-items: center;
            justify-content: center; font-size: 1.4rem; margin-bottom: 1rem;
        }

        .icon-success { background: rgba(47, 82, 51, 0.1); color: var(--sawah); }
        .icon-danger { background: rgba(168, 84, 63, 0.1); color: var(--tanah); }
        .icon-gold { background: rgba(184, 134, 59, 0.12); color: var(--lumbung); }
        .icon-ocean { background: rgba(53, 88, 107, 0.1); color: var(--langit); }

        .card-info .card-img-top {
            transition: transform 0.5s ease;
            height: 210px; object-fit: cover; border-radius: var(--radius) var(--radius) 0 0;
        }

        .card-info:hover .card-img-top { transform: scale(1.04); }

        .card-info .badge-custom {
            font-family: var(--font-mono);
            font-weight: 600; padding: 0.35em 0.9em; border-radius: 50px; font-size: 0.7rem;
            letter-spacing: 0.4px; text-transform: uppercase;
            background: rgba(47, 82, 51, 0.08); color: var(--sawah);
        }

        .card-info h6 { font-weight: 700; color: var(--ink); line-height: 1.4; margin-bottom: 0.6rem; font-size: 1.08rem; font-family: var(--font-display); }

        .card-info .btn-success {
            background: var(--sawah); border: none; border-radius: var(--radius-sm);
            font-weight: 600; padding: 0.55rem 1.4rem; transition: background 0.2s ease;
        }
        .card-info .btn-success:hover { background: var(--sawah-dark); }

        /* --- Helper section --- */
        .section-eyebrow {
            display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-family: var(--font-mono);
            font-size: 0.76rem; letter-spacing: 1px; text-transform: uppercase; color: var(--sawah);
            padding: 0.35rem 0; margin-bottom: 1rem; border-bottom: 2px solid var(--lumbung);
        }

        .section-title { font-family: var(--font-display); font-weight: 600; font-size: 2.1rem; color: var(--ink); margin-bottom: 1rem; }

        /* --- Footer --- */
        footer { background: var(--sawah-dark); color: rgba(246,244,236,0.72); padding: 4rem 0 2.25rem; margin-top: 5rem; }
        footer h5 { color: var(--paper); font-weight: 600; margin-bottom: 1.4rem; font-size: 1.25rem; font-family: var(--font-display); display: flex; align-items: center; gap: 10px; }
        footer .footer-logo { width: 34px; height: 34px; object-fit: contain; border-radius: 8px; background: #fff; padding: 2px; }
        footer a { color: var(--lumbung-light); text-decoration: none; font-weight: 500; transition: opacity 0.2s ease; }
        footer a:hover { opacity: 0.75; }
        footer .footer-divider { border-color: rgba(246,244,236,0.12); margin: 2rem 0; }
        footer .social-icon {
            display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px;
            border-radius: 50%; border: 1px solid rgba(246,244,236,0.18); color: rgba(246,244,236,0.72); transition: all 0.2s ease; margin-right: 8px;
        }
        footer .social-icon:hover { border-color: rgba(246,244,236,0.4); color: var(--paper); }

        /* --- Animasi (dipakai secukupnya, tidak berlebihan) --- */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(26px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in-up { animation: fadeInUp 0.6s ease forwards; opacity: 0; }

        @media (prefers-reduced-motion: reduce) {
            .fade-in-up { animation: none; opacity: 1; }
            html { scroll-behavior: auto; }
        }

        /* --- Responsive --- */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .hero .lead { font-size: 0.98rem; }
            .hero { padding-top: 4.5rem; }
            .ledger-amount { font-size: 1.7rem; }
            .navbar-brand { font-size: 1rem; }
            .navbar-brand .brand-logo { width: 32px; height: 32px; }
            .btn-login { padding: 0.4rem 1rem !important; font-size: 0.82rem !important; width: 100%; justify-content: center; }
            .section-title { font-size: 1.5rem; }
            .stempel { width: 52px; height: 52px; font-size: 0.42rem; top: 1rem; right: 1rem; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            @if(\App\Models\DesaProfil::current()->logo ?? false)
                <img src="{{ asset('storage/'.\App\Models\DesaProfil::current()->logo) }}" alt="Logo {{ \App\Models\DesaProfil::current()->nama_desa }}" class="brand-logo">
            @else
                <i class="bi bi-building"></i>
            @endif
            {{ \App\Models\DesaProfil::current()->nama_desa }}
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active':'' }}" href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#profil">
                        <i class="bi bi-info-circle me-1"></i> Profil Desa
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#peta">
                        <i class="bi bi-geo-alt me-1"></i> Peta Desa
                    </a> --}}
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#kepala-desa">
                        <i class="bi bi-person-badge me-1"></i> Kepala Desa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active':'' }}" href="{{ route('artikel.index') }}">
                        <i class="bi bi-newspaper me-1"></i> Artikel
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('apbdes') ? 'active':'' }}" href="{{ route('apbdes') }}">
                        <i class="bi bi-cash-stack me-1"></i> APBDes
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dokumentasi') ? 'active':'' }}" href="{{ route('dokumentasi') }}">
                        <i class="bi bi-images me-1"></i> Dokumentasi
                    </a> --}}
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="nav-link btn-login" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right"></i> Login Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <h5>
                    @if(\App\Models\DesaProfil::current()->logo ?? false)
                        <img src="{{ asset('storage/'.\App\Models\DesaProfil::current()->logo) }}" alt="Logo" class="footer-logo">
                    @else
                        <i class="bi bi-building"></i>
                    @endif
                    {{ \App\Models\DesaProfil::current()->nama_desa }}
                </h5>
                <p class="mb-2">
                    <i class="bi bi-geo-alt me-2"></i>{{ \App\Models\DesaProfil::current()->alamat_kantor }}
                </p>
                <p>
                    <i class="bi bi-map me-2"></i>{{ \App\Models\DesaProfil::current()->kecamatan }},
                    {{ \App\Models\DesaProfil::current()->kabupaten }},
                    {{ \App\Models\DesaProfil::current()->provinsi }}
                </p>
                <div class="mt-3">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 text-lg-end">
                <p class="mb-2"><i class="bi bi-clock me-2"></i>Sistem Informasi Desa</p>
                <p style="opacity: 0.6; font-size: 0.9rem;">&copy; {{ date('Y') }} Transparansi APBDes untuk masyarakat.</p>
                <a href="{{ route('login') }}" class="small"><i class="bi bi-shield-lock me-1"></i>Login Admin</a>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="text-center" style="opacity: 0.5; font-size: 0.85rem; font-family: var(--font-mono);">
            dicatat &amp; dijaga oleh warga {{ \App\Models\DesaProfil::current()->nama_desa }}
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbarCollapse = document.querySelector('.navbar-collapse');
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (navbarCollapse.classList.contains('show')) {
                    navbarCollapse.classList.remove('show');
                }
            });
        });

        // Reveal halus saat elemen ".reveal" masuk viewport (sekali saja, tidak berulang)
        const revealEls = document.querySelectorAll('.reveal');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        revealEls.forEach(el => revealObserver.observe(el));
    });
</script>
</body>
</html>