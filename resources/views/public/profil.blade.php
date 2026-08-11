<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profil->nama_desa ?? config('app.name') }}</title>
    @fonts

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root{
            --green:#198754; --green-dark:#14603c; --green-light:#e8f5ee;
            --ink:#1b1b18; --muted:#6b7280; --border:#e5e7eb;
        }
        *{box-sizing:border-box;}
        body{margin:0;font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif;color:var(--ink);line-height:1.6;}
        img{max-width:100%;display:block;}
        .container{max-width:1080px;margin:0 auto;padding:0 1.5rem;}

        .site-header{position:sticky;top:0;background:#fff;border-bottom:1px solid var(--border);z-index:20;}
        .site-header .container{display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding-block:.75rem;}
        .site-header .brand{display:flex;align-items:center;gap:.75rem;}
        .site-header img.logo{width:40px;height:40px;object-fit:contain;border-radius:8px;}
        .site-header h1{font-size:1.05rem;margin:0;font-weight:700;}
        .site-header p{margin:0;font-size:.8rem;color:var(--muted);}
        .site-nav{display:none;gap:1.25rem;font-size:.9rem;}
        .site-nav a{color:var(--ink);text-decoration:none;font-weight:600;}
        .site-nav a:hover{color:var(--green);}
        @media (min-width:700px){.site-nav{display:flex;}}

        .hero{position:relative;color:#fff;padding:5rem 0 4rem;
            background:linear-gradient(180deg,rgba(20,96,60,.85),rgba(20,96,60,.92)), var(--hero-bg, linear-gradient(135deg,#198754,#14603c)) center/cover no-repeat;}
        .hero .eyebrow{text-transform:uppercase;letter-spacing:.08em;font-size:.75rem;opacity:.85;}
        .hero h2{font-size:2.4rem;margin:.4rem 0 .5rem;font-weight:800;}
        .hero p.lead{max-width:640px;opacity:.92;}
        .hero-stats{display:flex;flex-wrap:wrap;gap:1.5rem;margin-top:2rem;}
        .hero-stats div{background:rgba(255,255,255,.12);border-radius:12px;padding:.9rem 1.2rem;min-width:130px;}
        .hero-stats strong{display:block;font-size:1.3rem;}
        .hero-stats span{font-size:.75rem;opacity:.85;}

        .section{padding:4rem 0;}
        .section.alt{background:#fafbfc;}
        .section h3{font-size:1.6rem;margin-bottom:.3rem;font-weight:800;}
        .section .section-sub{color:var(--muted);margin-bottom:2rem;}

        .grid-2{display:grid;grid-template-columns:1.4fr 1fr;gap:2.5rem;}
        @media (max-width:820px){.grid-2{grid-template-columns:1fr;}}

        .card{background:#fff;border:1px solid var(--border);border-radius:16px;padding:1.5rem;}
        .contact-list{list-style:none;margin:0;padding:0;}
        .contact-list li{display:flex;gap:.6rem;padding:.5rem 0;border-bottom:1px solid var(--border);align-items:flex-start;}
        .contact-list li:last-child{border-bottom:none;}
        .contact-list i{color:var(--green);margin-top:.15rem;}

        .vm-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;}
        @media (max-width:700px){.vm-grid{grid-template-columns:1fr;}}
        .vm-card{background:var(--green-light);border-radius:16px;padding:1.5rem;}
        .vm-card h4{color:var(--green-dark);margin-top:0;}

        .compass{display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;margin-bottom:2rem;}
        @media (min-width:700px){.compass{grid-template-columns:repeat(4,1fr);}}
        .compass div{background:#fff;border:1px solid var(--border);border-radius:12px;padding:1rem;text-align:center;}
        .compass i{font-size:1.3rem;color:var(--green);}
        .compass small{display:block;color:var(--muted);text-transform:uppercase;font-size:.7rem;letter-spacing:.05em;margin-top:.3rem;}
        .compass strong{display:block;margin-top:.2rem;}

        .chip-list{display:flex;flex-wrap:wrap;gap:.5rem;}
        .chip{background:var(--green-light);color:var(--green-dark);border-radius:999px;padding:.35rem .9rem;font-size:.85rem;font-weight:600;}

        .map-wrap{border-radius:16px;overflow:hidden;border:1px solid var(--border);}
        #publicMap{width:100%;height:320px;}

        .kades{display:flex;gap:2rem;align-items:flex-start;}
        @media (max-width:700px){.kades{flex-direction:column;align-items:center;text-align:center;}}
        .kades img{width:150px;height:150px;object-fit:cover;border-radius:50%;border:4px solid var(--green-light);}
        .kades blockquote{margin:.8rem 0 0;font-style:italic;color:#374151;border-left:3px solid var(--green);padding-left:1rem;}

        footer{background:var(--ink);color:#d1d5db;padding:2.5rem 0;font-size:.9rem;}
        footer strong{color:#fff;}
        .badge-empty{color:var(--muted);font-size:.9rem;}
    </style>
</head>
<body>

@if($profil)
    @php
        $dusunList = collect(explode(',', $profil->dusun ?? ''))->map(fn($d) => trim($d))->filter();
    @endphp

    <header class="site-header">
        <div class="container">
            <div class="brand">
                @if($profil->logo)
                    <img src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama_desa }}" class="logo">
                @endif
                <div>
                    <h1>{{ $profil->nama_desa }}</h1>
                    @if($profil->kecamatan || $profil->kabupaten)
                        <p>{{ collect([$profil->kecamatan, $profil->kabupaten])->filter()->implode(', ') }}</p>
                    @endif
                </div>
            </div>
            <nav class="site-nav">
                <a href="#tentang">Tentang</a>
                @if($profil->visi || $profil->misi)<a href="#visi-misi">Visi &amp; Misi</a>@endif
                <a href="#wilayah">Wilayah</a>
                @if($profil->kepala_desa)<a href="#kepala-desa">Kepala Desa</a>@endif
            </nav>
        </div>
    </header>

    <section class="hero" @if($profil->foto_kantor) style="--hero-bg:url('{{ asset('storage/'.$profil->foto_kantor) }}')" @endif>
        <div class="container">
            <div class="eyebrow">Website Resmi</div>
            <h2>{{ $profil->nama_desa }}</h2>
            <p class="lead">
                {{ collect([$profil->kecamatan, $profil->kabupaten, $profil->provinsi])->filter()->implode(', ') }}
            </p>

            <div class="hero-stats">
                @if($profil->tahun_berdiri)
                    <div><strong>{{ $profil->tahun_berdiri }}</strong><span>Tahun Berdiri</span></div>
                @endif
                @if($profil->luas_wilayah)
                    <div><strong>{{ $profil->luas_wilayah }}</strong><span>Luas Wilayah</span></div>
                @endif
                @if($profil->jumlah_penduduk)
                    <div><strong>{{ number_format($profil->jumlah_penduduk,0,',','.') }}</strong><span>Jiwa</span></div>
                @endif
                @if($dusunList->isNotEmpty())
                    <div><strong>{{ $dusunList->count() }}</strong><span>Dusun</span></div>
                @endif
            </div>
        </div>
    </section>

    <section class="section" id="tentang">
        <div class="container">
            <h3>Tentang Desa</h3>
            <p class="section-sub">Sejarah singkat dan informasi kontak resmi</p>

            <div class="grid-2">
                <div>
                    @if($profil->sejarah)
                        <p style="white-space:pre-line">{{ $profil->sejarah }}</p>
                    @else
                        <p class="badge-empty">Sejarah desa belum ditambahkan.</p>
                    @endif
                </div>

                <div class="card">
                    <h4 style="margin-top:0;">Kontak &amp; Alamat</h4>
                    <ul class="contact-list">
                        @if($profil->alamat_kantor)
                            <li><i class="bi bi-geo-alt"></i> {{ $profil->alamat_kantor }}</li>
                        @endif
                        @if($profil->no_telp)
                            <li><i class="bi bi-telephone"></i> {{ $profil->no_telp }}</li>
                        @endif
                        @if($profil->email)
                            <li><i class="bi bi-envelope"></i> {{ $profil->email }}</li>
                        @endif
                        @if(!$profil->alamat_kantor && !$profil->no_telp && !$profil->email)
                            <li class="badge-empty">Kontak belum diisi.</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @if($profil->visi || $profil->misi)
    <section class="section alt" id="visi-misi">
        <div class="container">
            <h3>Visi &amp; Misi</h3>
            <p class="section-sub">Arah dan tujuan pembangunan desa</p>
            <div class="vm-grid">
                @if($profil->visi)
                    <div class="vm-card">
                        <h4>Visi</h4>
                        <p style="white-space:pre-line">{{ $profil->visi }}</p>
                    </div>
                @endif
                @if($profil->misi)
                    <div class="vm-card">
                        <h4>Misi</h4>
                        <p style="white-space:pre-line">{{ $profil->misi }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    <section class="section" id="wilayah">
        <div class="container">
            <h3>Wilayah Desa</h3>
            <p class="section-sub">Batas wilayah, dusun, dan lokasi kantor desa</p>

            <div class="compass">
                <div><i class="bi bi-arrow-up-short"></i><small>Utara</small><strong>{{ $profil->batas_utara ?: '-' }}</strong></div>
                <div><i class="bi bi-arrow-down-short"></i><small>Selatan</small><strong>{{ $profil->batas_selatan ?: '-' }}</strong></div>
                <div><i class="bi bi-arrow-right-short"></i><small>Timur</small><strong>{{ $profil->batas_timur ?: '-' }}</strong></div>
                <div><i class="bi bi-arrow-left-short"></i><small>Barat</small><strong>{{ $profil->batas_barat ?: '-' }}</strong></div>
            </div>

            @if($dusunList->isNotEmpty())
                <div class="chip-list" style="margin-bottom:2rem;">
                    @foreach($dusunList as $dusun)
                        <span class="chip">{{ $dusun }}</span>
                    @endforeach
                </div>
            @endif

            @if($profil->latitude && $profil->longitude)
                <div class="map-wrap">
                    <div id="publicMap"></div>
                </div>
            @elseif($profil->peta_wilayah)
                <img src="{{ asset('storage/'.$profil->peta_wilayah) }}" alt="Peta wilayah {{ $profil->nama_desa }}" style="border-radius:16px;">
            @endif
        </div>
    </section>

    @if($profil->kepala_desa || $profil->sambutan_kepala_desa)
    <section class="section alt" id="kepala-desa">
        <div class="container">
            <h3>Kepala Desa</h3>
            <p class="section-sub">Sambutan dari pimpinan desa</p>

            <div class="kades">
                @if($profil->foto_kepala_desa)
                    <img src="{{ asset('storage/'.$profil->foto_kepala_desa) }}" alt="{{ $profil->kepala_desa }}">
                @endif
                <div>
                    <strong style="font-size:1.1rem;">{{ $profil->kepala_desa }}</strong>
                    <div style="color:var(--muted);font-size:.9rem;">{{ $profil->jabatan_kepala_desa ?: 'Kepala Desa' }}</div>
                    @if($profil->sambutan_kepala_desa)
                        <blockquote>{{ $profil->sambutan_kepala_desa }}</blockquote>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    <footer>
        <div class="container">
            <strong>{{ $profil->nama_desa }}</strong>
            <p>{{ collect([$profil->alamat_kantor, $profil->kecamatan, $profil->kabupaten, $profil->provinsi])->filter()->implode(', ') }}</p>
            <p>&copy; {{ date('Y') }} Pemerintah {{ $profil->nama_desa }}. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @if($profil->latitude && $profil->longitude)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lat = {{ $profil->latitude }};
            const lng = {{ $profil->longitude }};
            const map = L.map('publicMap', { scrollWheelZoom: false }).setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            L.marker([lat, lng]).addTo(map)
                .bindPopup(@json($profil->alamat_kantor ?: $profil->nama_desa))
                .openPopup();
        });
    </script>
    @endif

@else
    <div class="container" style="padding:4rem 0;text-align:center;">
        <p>Profil desa belum diisi. Silakan lengkapi lewat halaman admin terlebih dahulu.</p>
    </div>
@endif

</body>
</html>
