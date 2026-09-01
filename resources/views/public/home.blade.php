@extends('layouts.app')
@section('title','Beranda')

{{--
    CATATAN UNTUK DEVELOPER (boleh dihapus setelah dibaca):

    Halaman ini menggabungkan Beranda + Profil Desa jadi satu halaman "portofolio".
    Beberapa variabel di bawah ini kemungkinan BELUM ada di controller/model kamu.
    Semua sudah dibungkus fallback (??) supaya halaman tetap tampil walau datanya
    belum diisi -- tapi supaya benar-benar hidup, tambahkan kolom berikut:

    Tabel desa_profils (tambahan):
      - logo                 (string, path file, contoh: 'profil/logo-desa.png')
      - foto_kepala_desa     (string, path file)
      - nama_kepala_desa     (string)
      - jabatan_kepala_desa  (string, default 'Kepala Desa')
      - sambutan_kepala_desa (text)
      - sejarah              (text)
      - visi                 (text)
      - misi                 (text, satu poin per baris -- akan dipecah pakai explode("\n", ...))
      - luas_wilayah         (string, contoh '12,4 km²')
      - jumlah_penduduk      (integer)
      - dusun                (text, daftar nama dusun dipisah koma -- cth: "Dusun I, Dusun II")
      - jumlah_dusun         (integer, opsional -- kalau kosong akan dihitung otomatis dari kolom "dusun")
      - tahun_berdiri        (string/integer)
      - latitude             (decimal 10,7 -- titik koordinat kantor desa)
      - longitude            (decimal 10,7 -- titik koordinat kantor desa)
      - peta_wilayah         (string, path file gambar peta administratif -- opsional)

    Controller (HomeController@index) tinggal kirim $profil seperti biasa --
    semua field baru otomatis ikut lewat $profil->nama_kolom.
--}}

@php
    // Pecah daftar nama dusun (dipisah koma) jadi array bersih, buang yang kosong/spasi
    $dusunList = collect(explode(',', $profil->dusun ?? ''))
        ->map(fn($d) => trim($d))
        ->filter(fn($d) => $d !== '')
        ->values();

    // Jumlah dusun: pakai hasil hitung dari daftar nama, fallback ke kolom jumlah_dusun kalau ada
    $jumlahDusun = $dusunList->isNotEmpty() ? $dusunList->count() : ($profil->jumlah_dusun ?? null);
@endphp

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero text-center">
    <div class="container fade-in-up">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                @if($profil->logo ?? false)
                    <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama_desa }}"
                         style="width: 88px; height: 88px; object-fit: contain; background: #fff; border-radius: 20px; padding: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); margin-bottom: 1.5rem;">
                @endif

                <div class="hero-tag">
                    <i class="bi bi-geo-alt-fill"></i> {{ $profil->kecamatan }}, {{ $profil->kabupaten }}
                </div>

                <h1>Selamat datang di<br><em>{{ $profil->nama_desa }}</em></h1>
                <p class="lead">{{ $profil->kecamatan }}, {{ $profil->kabupaten }}, {{ $profil->provinsi }}</p>

                <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                    <a href="{{ route('apbdes') }}" class="btn btn-paper btn-lg">
                        <i class="bi bi-cash-coin me-2"></i>Lihat Transparansi APBDes
                    </a>
                    <a href="#profil" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-building me-2"></i>Profil Desa
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- terrace divider - kontur sawah bertingkat, ciri khas halaman ini --}}
    <div class="terrace-divider">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path fill="#f6f4ec" d="M0,110 L0,86 L160,86 L160,64 L320,64 L320,78 L480,78 L480,48 L640,48 L640,66 L800,66 L800,36 L960,36 L960,58 L1120,58 L1120,30 L1280,30 L1280,50 L1440,50 L1440,110 Z"></path>
        </svg>
    </div>
</section>

{{-- ============ STATISTIK APBDes - CINEMATIC ============ --}}
<section class="stat-cinematic">
    <div class="stat-cinematic-noise"></div>
    <div class="container position-relative">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow" style="color: rgba(255,255,255,0.6);">
                <i class="bi bi-bar-chart-line"></i> Transparansi Anggaran
            </span>
            <h2 class="section-title" style="color:#fff;">Ringkasan APBDes {{ $tahun }}</h2>
        </div>

        <div class="row g-0 justify-content-center align-items-stretch">
            <div class="col-md-5 stat-block reveal">
                <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <p class="stat-label">Pendapatan Desa</p>
                <h2 class="stat-number" data-count="{{ $pendapatan }}">Rp 0</h2>
                <p class="stat-caption">Total pendapatan desa yang telah dianggarkan pada tahun anggaran {{ $tahun }}.</p>
            </div>

            <div class="col-md-1 d-none d-md-flex align-items-center justify-content-center">
                <div class="stat-divider"></div>
            </div>

            <div class="col-md-5 stat-block reveal">
                <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
                <p class="stat-label">Belanja Desa</p>
                <h2 class="stat-number" data-count="{{ $belanja }}">Rp 0</h2>
                <p class="stat-caption">Total belanja desa yang telah direalisasikan pada tahun anggaran {{ $tahun }}.</p>
            </div>
        </div>

        <div class="text-center mt-5 reveal">
            <a href="{{ route('apbdes') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                <i class="bi bi-cash-coin me-2"></i>Lihat Rincian APBDes
            </a>
        </div>
    </div>
</section>

{{-- ============ PROFIL DESA (sejarah + data wilayah) ============ --}}
<section id="profil" class="container my-5 py-4">
    <div class="row align-items-center g-5">
        <div class="col-lg-6 reveal">
            <span class="section-eyebrow"><i class="bi bi-book"></i> Sejarah &amp; Profil</span>
            <h2 class="section-title">Mengenal {{ $profil->nama_desa }} lebih dekat</h2>
            <p style="font-size: 1.02rem; line-height: 1.85; color: var(--ink-soft);">
                {{ $profil->sejarah ?? 'Sejarah dan profil desa akan tampil di sini. Silakan lengkapi kolom "sejarah" pada data profil desa melalui panel admin.' }}
            </p>

            <div class="row g-3 mt-3">
                <div class="col-6 col-sm-3">
                    <div class="text-center p-3" style="background: var(--paper-raised); border: 1px solid var(--line); border-radius: var(--radius-sm);">
                        <i class="bi bi-rulers" style="color: var(--sawah); font-size:1.2rem;"></i>
                        <h6 class="mt-2 mb-0 display-font" style="font-size:1rem;">{{ $profil->luas_wilayah ?? '-' }}</h6>
                        <small class="text-muted" style="font-family: var(--font-mono); font-size: 0.72rem;">Luas Wilayah</small>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="text-center p-3" style="background: var(--paper-raised); border: 1px solid var(--line); border-radius: var(--radius-sm);">
                        <i class="bi bi-people" style="color: var(--sawah); font-size:1.2rem;"></i>
                        <h6 class="mt-2 mb-0 display-font" style="font-size:1rem;">{{ $profil->jumlah_penduduk ? number_format($profil->jumlah_penduduk,0,',','.') : '-' }}</h6>
                        <small class="text-muted" style="font-family: var(--font-mono); font-size: 0.72rem;">Penduduk</small>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="text-center p-3" style="background: var(--paper-raised); border: 1px solid var(--line); border-radius: var(--radius-sm);">
                        <i class="bi bi-signpost-split" style="color: var(--sawah); font-size:1.2rem;"></i>
                        <h6 class="mt-2 mb-0 display-font" style="font-size:1rem;">{{ $jumlahDusun ?? '-' }}</h6>
                        <small class="text-muted" style="font-family: var(--font-mono); font-size: 0.72rem;">Dusun</small>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="text-center p-3" style="background: var(--paper-raised); border: 1px solid var(--line); border-radius: var(--radius-sm);">
                        <i class="bi bi-flag" style="color: var(--sawah); font-size:1.2rem;"></i>
                        <h6 class="mt-2 mb-0 display-font" style="font-size:1rem;">{{ $profil->tahun_berdiri ?? '-' }}</h6>
                        <small class="text-muted" style="font-family: var(--font-mono); font-size: 0.72rem;">Tahun Berdiri</small>
                    </div>
                </div>
            </div>

            {{-- Daftar nama dusun, tampil sebagai chip kalau datanya sudah diisi di admin --}}
            @if($dusunList->isNotEmpty())
                <div class="mt-3 pt-2">
                    <small class="text-muted d-block mb-2" style="font-family: var(--font-mono); font-size: 0.72rem; letter-spacing: 0.4px; text-transform: uppercase;">
                        <i class="bi bi-signpost-2 me-1"></i>Daftar Dusun
                    </small>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($dusunList as $dusun)
                            <span class="dusun-chip">{{ $dusun }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-6 reveal">
            @if($profil->logo ?? false)
                <div class="text-center p-5" style="background: var(--paper-raised); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow-sm);">
                    <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama_desa }}" style="max-width: 240px; width: 100%;">
                </div>
            @else
                <div class="d-flex align-items-center justify-content-center" style="height: 300px; background: var(--paper-raised); border: 1px dashed var(--line); border-radius: var(--radius);">
                    <i class="bi bi-image" style="font-size: 3.2rem; color: var(--line);"></i>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ============ PETA DESA ============ --}}
@if(($profil->latitude ?? false) && ($profil->longitude ?? false))
<section id="peta" class="container my-5 py-4">
    <div class="text-center mb-5 reveal">
        <span class="section-eyebrow"><i class="bi bi-geo-alt"></i> Lokasi</span>
        <h2 class="section-title">Peta {{ $profil->nama_desa }}</h2>
        <p style="color: var(--ink-soft); max-width: 560px; margin: 0 auto;">
            Titik lokasi kantor desa dan wilayah administratif {{ $profil->nama_desa }}.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-lg-{{ ($profil->peta_wilayah ?? false) ? '7' : '12' }} reveal">
            <div class="map-frame">
                <div id="petaDesa"></div>
            </div>
        </div>

        @if($profil->peta_wilayah ?? false)
        <div class="col-lg-5 reveal">
            <div class="h-100" style="background: var(--paper-raised); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow-sm); padding: 1rem;">
                <p class="ledger-label mb-3"><i class="bi bi-map"></i> Peta Wilayah Administratif</p>
                <img src="{{ asset('storage/'.$profil->peta_wilayah) }}" alt="Peta wilayah {{ $profil->nama_desa }}"
                     style="width: 100%; border-radius: var(--radius-sm); border: 1px solid var(--line);">
            </div>
        </div>
        @endif
    </div>
</section>
@endif

{{-- ============ VISI & MISI ============ --}}
@if(($profil->visi ?? false) || ($profil->misi ?? false))
<section class="py-5" style="background: var(--paper-raised); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow"><i class="bi bi-compass"></i> Arah Pembangunan</span>
            <h2 class="section-title">Visi &amp; Misi</h2>
        </div>
        <div class="row g-4">
            @if($profil->visi ?? false)
            <div class="col-md-5 reveal">
                <div class="card-info p-4 h-100">
                    <div class="icon-wrapper icon-gold"><i class="bi bi-stars"></i></div>
                    <h5 class="mb-3" style="color: var(--ink); font-size:1.1rem;">Visi</h5>
                    <p style="color: var(--ink-soft); line-height:1.8; margin-bottom:0;">{{ $profil->visi }}</p>
                </div>
            </div>
            @endif
            @if($profil->misi ?? false)
            <div class="col-md-7 reveal">
                <div class="card-info p-4 h-100">
                    <div class="icon-wrapper icon-ocean"><i class="bi bi-list-check"></i></div>
                    <h5 class="mb-3" style="color: var(--ink); font-size:1.1rem;">Misi</h5>
                    <ol class="ps-3 mb-0" style="color: var(--ink-soft); line-height:2;">
                        @foreach(explode("\n", $profil->misi) as $poin)
                            @if(trim($poin) !== '')
                                <li>{{ trim($poin) }}</li>
                            @endif
                        @endforeach
                    </ol>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- ============ KEPALA DESA ============ --}}
<section id="kepala-desa" class="container my-5 py-4">
    <div class="row align-items-center g-5">
        <div class="col-lg-4 text-center reveal">
            <div style="position: relative; display: inline-block;">
                @if($profil->foto_kepala_desa ?? false)
                    <img src="{{ asset('storage/'.$profil->foto_kepala_desa) }}" alt="{{ $profil->nama_kepala_desa ?? 'Kepala Desa' }}"
                         style="width: 240px; height: 240px; object-fit: cover; border-radius: 12px; border: 8px solid #fff; box-shadow: var(--shadow-md); transform: rotate(-2deg);">
                @else
                    <div style="width: 240px; height: 240px; border-radius: 12px; background: var(--paper); display:flex; align-items:center; justify-content:center; border: 8px solid #fff; box-shadow: var(--shadow-md); margin: 0 auto; transform: rotate(-2deg);">
                        <i class="bi bi-person-fill" style="font-size: 4.5rem; color: var(--line);"></i>
                    </div>
                @endif
                <div style="position:absolute; bottom: -8px; right: -8px; width:42px; height:42px; background: var(--lumbung); border-radius:50%; display:flex; align-items:center; justify-content:center; border: 3px solid #fff;">
                    <i class="bi bi-award-fill" style="color:#fff; font-size: 0.95rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-8 reveal">
            <span class="section-eyebrow"><i class="bi bi-person-badge"></i> Pimpinan Desa</span>
            <h2 class="section-title mb-1">{{ $profil->kepala_desa ?? 'Nama Kepala Desa' }}</h2>
            <p class="fw-semibold mb-3" style="color: var(--lumbung); font-family: var(--font-mono); font-size: 0.85rem; letter-spacing: 0.4px; text-transform: uppercase;">
                {{ $profil->jabatan_kepala_desa ?? 'Kepala Desa' }} {{ $profil->nama_desa }}
            </p>
            <div style="border-left: 3px solid var(--sawah); padding-left: 1.2rem;">
                <p style="font-size: 1.02rem; line-height: 1.85; font-style: italic; color: var(--ink-soft);">
                    "{{ $profil->sambutan_kepala_desa ?? 'Sambutan Kepala Desa akan tampil di sini. Silakan lengkapi kolom sambutan_kepala_desa melalui panel admin.' }}"
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ============ ARTIKEL & BERITA ============ --}}
<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 reveal">
        <div>
            <span class="section-eyebrow mb-1"><i class="bi bi-newspaper"></i> Artikel &amp; Berita</span>
            <h4 class="mb-0" style="font-family: var(--font-display); font-weight: 600;">Informasi terbaru dari desa</h4>
        </div>
        <a href="{{ route('artikel.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-4 py-2" style="border-color: var(--sawah); color: var(--sawah);">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-4">
        @forelse($artikelTerbaru as $a)
            <div class="col-md-4 reveal">
                <div class="card-info h-100">
                    @if($a->gambar)
                        <img src="{{ asset('storage/'.$a->gambar) }}" class="card-img-top" alt="{{ $a->judul }}">
                    @else
                        <div style="height:200px; background: var(--paper); display:flex; align-items:center; justify-content:center; border-radius: var(--radius) var(--radius) 0 0;">
                            <i class="bi bi-image" style="font-size: 2.6rem; color: var(--line);"></i>
                        </div>
                    @endif
                    <div class="card-body p-4">
                        <span class="badge-custom mb-2 d-inline-block">
                            <i class="bi bi-tag me-1"></i>{{ $a->kategori ?? 'Berita' }}
                        </span>
                        <h6>{{ Str::limit($a->judul, 60) }}</h6>
                        <p class="small mb-3" style="font-family: var(--font-mono); color: var(--ink-soft);">
                            {{ optional($a->tanggal_publish)->format('d M Y') }}
                            <span class="mx-1">·</span>
                            {{ $a->views ?? 0 }} dilihat
                        </p>
                        <a href="{{ route('artikel.show',$a->slug) }}" class="btn btn-success btn-sm">
                            Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 2.8rem; color: var(--line);"></i>
                    <p class="mt-3" style="color: var(--ink-soft);">Belum ada artikel yang dipublikasikan.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* ===== Statistik APBDes - Cinematic ===== */
    .stat-cinematic {
        position: relative;
        background: linear-gradient(160deg, #10241a 0%, #1c3626 45%, #0d1f16 100%);
        padding: 6rem 0 5.5rem;
        margin-top: -1.25rem;
        overflow: hidden;
    }
    .stat-cinematic::before {
        content: '';
        position: absolute; inset: 0;
        background-image:
            radial-gradient(circle at 15% 20%, rgba(255,255,255,0.06), transparent 40%),
            radial-gradient(circle at 85% 75%, rgba(255,255,255,0.05), transparent 45%);
        pointer-events: none;
    }
    .stat-cinematic-noise {
        position: absolute; inset: 0;
        background-image: repeating-linear-gradient(0deg, rgba(255,255,255,0.015) 0px, rgba(255,255,255,0.015) 1px, transparent 1px, transparent 3px);
        pointer-events: none;
    }
    .stat-cinematic .container { position: relative; z-index: 1; }

    .stat-block {
        text-align: center;
        padding: 2rem 1.5rem;
    }
    .stat-icon {
        width: 56px; height: 56px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        color: #e8c78a;
        font-size: 1.3rem;
    }
    .stat-label {
        font-family: var(--font-mono);
        letter-spacing: 1.5px;
        text-transform: uppercase;
        font-size: 0.78rem;
        color: rgba(255,255,255,0.55);
        margin-bottom: 0.5rem;
    }
    .stat-number {
        font-family: var(--font-display);
        font-weight: 700;
        font-size: clamp(2rem, 4vw, 3rem);
        color: #fff;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
        text-shadow: 0 0 30px rgba(255,255,255,0.15);
    }
    .stat-caption {
        color: rgba(255,255,255,0.55);
        font-size: 0.92rem;
        max-width: 320px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .stat-divider {
        width: 1px; height: 120px;
        background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.25), transparent);
    }
    @media (max-width: 767px) {
        .stat-cinematic { padding: 4rem 0; }
        .stat-block { padding: 1.5rem 1rem; }
    }

    /* ===== Existing styles ===== */
    .dusun-chip {
        display: inline-flex;
        align-items: center;
        font-family: var(--font-mono);
        font-size: 0.78rem;
        letter-spacing: 0.2px;
        padding: 0.35rem 0.9rem;
        border-radius: 50px;
        background: rgba(47, 82, 51, 0.07);
        color: var(--sawah);
        border: 1px solid rgba(47, 82, 51, 0.15);
    }
    .map-frame {
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        height: 100%;
        min-height: 340px;
    }
    .map-frame #petaDesa {
        width: 100%;
        height: 100%;
        min-height: 340px;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 10px;
        font-family: var(--font-body);
    }
</style>

{{-- Animasi count-up untuk angka Pendapatan & Belanja Desa --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nums = document.querySelectorAll('.stat-number[data-count]');
    const formatRupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    const animateNumber = (el) => {
        const target = parseFloat(el.getAttribute('data-count')) || 0;
        const duration = 1400;
        const start = performance.now();

        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
            el.textContent = formatRupiah(target * eased);
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateNumber(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.4 });

    nums.forEach(el => observer.observe(el));
});
</script>

@if(($profil->latitude ?? false) && ($profil->longitude ?? false))
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $profil->latitude }};
        const lng = {{ $profil->longitude }};

        const map = L.map('petaDesa', {
            scrollWheelZoom: false
        }).setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup(@json($profil->nama_desa))
            .openPopup();

        map.on('focus', function () { map.scrollWheelZoom.enable(); });
        map.on('blur', function () { map.scrollWheelZoom.disable(); });
    });
</script>
@endif
@endsection