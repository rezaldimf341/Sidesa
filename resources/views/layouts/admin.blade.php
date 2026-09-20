<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') · SID {{ \App\Models\DesaProfil::current()->nama_desa }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <!-- SweetAlert2: dipakai untuk notifikasi animasi berhasil login -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(\App\Models\DesaProfil::current()->logo ?? false)
    <link rel="icon" href="{{ asset('storage/'.\App\Models\DesaProfil::current()->logo) }}">
    @endif

    <style>
        /*
            Panel admin memakai identitas yang sama dengan situs publik: "Buku Kas Desa".
            Sawah (hijau) = warna kerja utama, Lumbung (emas) = aksen/status aktif,
            Tanah (terakota) = peringatan/keluar, garis putus-putus & kontur = motif buku kas.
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
            --sidebar-w: 264px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background: var(--paper);
            color: var(--ink);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .display-font { font-family: var(--font-display); }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #e7e3d6; }
        ::-webkit-scrollbar-thumb { background: var(--sawah); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--sawah-dark); }

        a:focus-visible, button:focus-visible, .nav-link:focus-visible, input:focus-visible, select:focus-visible {
            outline: 2px solid var(--lumbung);
            outline-offset: 2px;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            background: linear-gradient(175deg, var(--sawah-dark) 0%, var(--sawah) 78%, #1e3d28 100%);
            color: #eef3ec;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.3s ease;
        }

        /* kontur halus meniru garis sawah bertingkat — motif yang sama dengan hero situs publik */
        .sidebar::before {
            content: '';
            position: absolute; inset: 0;
            background-image: repeating-linear-gradient(
                -35deg,
                rgba(255,255,255,0.045) 0px,
                rgba(255,255,255,0.045) 1px,
                transparent 1px,
                transparent 34px
            );
            pointer-events: none;
        }

        .sidebar-inner {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 1.35rem 1.25rem;
            border-bottom: 1px dashed rgba(255,255,255,0.16);
        }

        .sidebar .brand-icon {
            width: 42px; height: 42px;
            flex-shrink: 0;
            border-radius: 11px;
            background: rgba(255,255,255,0.09);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem;
            color: var(--lumbung-light);
            overflow: hidden;
        }
        .sidebar .brand-icon img { width: 100%; height: 100%; object-fit: cover; }

        .sidebar .brand-text .name {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 1.02rem;
            line-height: 1.2;
            color: #fff;
        }
        .sidebar .brand-text .tag {
            font-family: var(--font-mono);
            font-size: 0.66rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: rgba(238,243,236,0.55);
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.1rem 0.85rem;
            overflow-y: auto;
        }

        .sidebar-label {
            font-family: var(--font-mono);
            font-size: 0.66rem;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: rgba(238,243,236,0.42);
            padding: 0.4rem 0.65rem 0.5rem;
        }

        .sidebar-nav a {
            color: rgba(238,243,236,0.82);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0.62rem 0.75rem;
            margin-bottom: 3px;
            border-radius: var(--radius-sm);
            font-weight: 500;
            font-size: 0.91rem;
            position: relative;
            border-left: 3px solid transparent;
            transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        }

        .sidebar-nav a i { font-size: 1.02rem; width: 20px; text-align: center; opacity: 0.9; }

        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.07);
            color: #fff;
        }

        .sidebar-nav a.active {
            background: rgba(226,185,106,0.14);
            border-left-color: var(--lumbung-light);
            color: #fff;
            font-weight: 600;
        }
        .sidebar-nav a.active i { color: var(--lumbung-light); opacity: 1; }

        .sidebar-divider {
            border-top: 1px dashed rgba(255,255,255,0.14);
            margin: 0.65rem 0.65rem;
        }

        .sidebar-foot {
            padding: 0.9rem 0.85rem 1.15rem;
            border-top: 1px dashed rgba(255,255,255,0.14);
        }

        .sidebar-foot form button {
            width: 100%;
            display: flex; align-items: center; gap: 11px;
            background: none; border: none;
            color: #f0c7ba;
            padding: 0.62rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.91rem;
            font-weight: 500;
            text-align: left;
            transition: background 0.18s ease;
        }
        .sidebar-foot form button:hover { background: rgba(168,84,63,0.25); color: #fff; }

        /* toggle khusus mobile */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 14px; left: 14px;
            z-index: 1060;
            width: 42px; height: 42px;
            border-radius: 11px;
            background: var(--sawah-dark);
            color: #fff;
            border: none;
            align-items: center; justify-content: center;
            box-shadow: var(--shadow-md);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(22,40,27,0.45);
            z-index: 1035;
        }

        /* ================= MAIN ================= */
        .main-content {
            margin-left: var(--sidebar-w);
            padding: 1.85rem 2rem 3rem;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.75rem;
            padding-bottom: 1.35rem;
            border-bottom: 1px dashed var(--line);
        }

        .topbar-eyebrow {
            font-family: var(--font-mono);
            font-size: 0.7rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin-bottom: 0.35rem;
            display: block;
        }

        .topbar h4 {
            font-weight: 600;
            margin: 0;
            font-size: 1.55rem;
            color: var(--ink);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--paper-raised);
            border: 1px solid var(--line);
            padding: 0.4rem 0.9rem 0.4rem 0.4rem;
            border-radius: 50px;
            box-shadow: var(--shadow-sm);
        }

        .topbar-user .stamp {
            width: 34px; height: 34px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: var(--paper);
            border: 1.5px dashed var(--lumbung);
            color: var(--sawah-dark);
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.85rem;
        }

        .topbar-user .who { line-height: 1.2; }
        .topbar-user .who .greet { font-size: 0.68rem; color: var(--ink-soft); }
        .topbar-user .who .name { font-size: 0.87rem; font-weight: 600; color: var(--ink); }

        /* ================= ALERTS (gaya nota buku kas) ================= */
        .alert {
            border-radius: var(--radius-sm);
            border: 1px solid var(--line);
            border-left: 3px dashed var(--sawah);
            background: var(--paper-raised);
            box-shadow: var(--shadow-sm);
            padding: 0.95rem 1.15rem;
            color: var(--ink);
        }
        .alert-success { border-left-color: var(--sawah); }
        .alert-danger, .alert-warning { border-left-color: var(--tanah); }
        .alert::before {
            content: attr(data-label);
            display: block;
            font-family: var(--font-mono);
            font-size: 0.66rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin-bottom: 0.25rem;
        }

        /* ================= util cards (dipakai halaman lain) ================= */
        .card-stat {
            border: 1px solid var(--line);
            border-left: 3px dashed var(--line);
            border-radius: var(--radius);
            background: var(--paper-raised);
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .card-stat:hover { box-shadow: var(--shadow-md); transform: translateY(-3px); }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); box-shadow: var(--shadow-md); }
            .sidebar.show { transform: translateX(0); }
            .sidebar-toggle { display: flex; }
            .sidebar-backdrop.show { display: block; }
            .main-content { margin-left: 0; padding: 4.5rem 1.1rem 2.5rem; }
            .topbar { margin-top: 0.25rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar, .card-stat, .sidebar-nav a { transition: none; }
        }
    </style>
</head>
<body>

<button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu">
    <i class="bi bi-list fs-4"></i>
</button>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="d-flex">
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-inner">
            <div class="brand">
                <div class="brand-icon">
                    @if(\App\Models\DesaProfil::current()->logo ?? false)
                        <img src="{{ asset('storage/'.\App\Models\DesaProfil::current()->logo) }}" alt="Logo">
                    @else
                        <i class="bi bi-building"></i>
                    @endif
                </div>
                <div class="brand-text">
                    <div class="name">{{ \App\Models\DesaProfil::current()->nama_desa }}</div>
                    <div class="tag">Panel Admin · Buku Kas Desa</div>
                </div>
            </div>

            <div class="sidebar-nav">
                <div class="sidebar-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active':'' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('admin.apbdes.index') }}" class="{{ request()->routeIs('admin.apbdes.*') ? 'active':'' }}">
                    <i class="bi bi-cash-coin"></i> APBDes
                </a>
                {{-- <a href="{{ route('admin.dokumentasi.index') }}" class="{{ request()->routeIs('admin.dokumentasi.*') ? 'active':'' }}">
                    <i class="bi bi-images"></i> Dokumentasi --}}
                </a>
                <a href="{{ route('admin.artikel.index') }}" class="{{ request()->routeIs('admin.artikel.*') ? 'active':'' }}">
                    <i class="bi bi-newspaper"></i> Artikel / Berita
                </a>
                <a href="{{ route('admin.profil.edit') }}" class="{{ request()->routeIs('admin.profil.*') ? 'active':'' }}">
                    <i class="bi bi-signpost-2"></i> Profil Desa
                </a>

                <div class="sidebar-divider"></div>
                <div class="sidebar-label">Lainnya</div>
                <a href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-globe"></i> Lihat Situs Publik
                </a>
            </div>

            <div class="sidebar-foot">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="main-content flex-fill">
        <div class="topbar">
            <div>
                <span class="topbar-eyebrow">{{ now()->translatedFormat('l, d F Y') }}</span>
                <h4>@yield('title')</h4>
            </div>

            <div class="topbar-user">
                @php $namaUser = auth()->user()->name ?? 'Admin'; @endphp
                <div class="stamp">{{ strtoupper(substr($namaUser, 0, 1)) }}</div>
                <div class="who">
                    <div class="greet">Masuk sebagai</div>
                    <div class="name">{{ $namaUser }}</div>
                </div>
            </div>
        </div>

        {{--
            Notifikasi umum (dari session('success') / session('error')) tetap dipertahankan
            untuk aksi-aksi biasa seperti simpan/hapus data, BUKAN untuk login.
        --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" data-label="Berhasil" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" data-label="Gagal" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" data-label="Periksa Kembali" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');

        function openSidebar() {
            sidebar.classList.add('show');
            backdrop.classList.add('show');
        }
        function closeSidebar() {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        }

        toggle?.addEventListener('click', () => {
            sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });
        backdrop?.addEventListener('click', closeSidebar);

        // Tutup drawer otomatis saat memilih menu di mobile
        sidebar?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeSidebar));
    })();
</script>

{{--
    ANIMASI BERHASIL LOGIN
    Muncul hanya sekali, tepat setelah admin login dan mendarat di dashboard,
    dipicu oleh flag session('login_success') yang di-set di LoginController
    (lihat instruksi di bawah kode ini). Session flash otomatis hilang setelah
    dibaca sekali, jadi notif tidak akan muncul lagi saat halaman di-refresh.
--}}
@if(session('login_success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Login berhasil!',
            html: 'Selamat datang kembali, <b>{{ $namaUser }}</b>',
            timer: 2200,
            timerProgressBar: true,
            showConfirmButton: false,
            allowOutsideClick: false,
            allowEscapeKey: false,
            background: 'var(--paper-raised)',
            color: 'var(--ink)',
            iconColor: '#2f5233',
            customClass: { popup: 'rounded-4' }
        });
    });
</script>
@endif

@yield('scripts')
</body>
</html>