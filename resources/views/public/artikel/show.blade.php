@extends('layouts.app')
@section('title', $artikel->judul)

@section('content')
<div class="container my-4 my-md-5 px-3 px-md-4">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <span class="badge bg-success-subtle text-success mb-2">{{ $artikel->kategori ?? 'Berita' }}</span>
            <h2 class="fs-4 fs-md-2">{{ $artikel->judul }}</h2>
            <p class="text-muted small">{{ optional($artikel->tanggal_publish)->format('d M Y') }} &middot; {{ $artikel->dilihat }}x dilihat</p>

            @if($artikel->gambar)
                <img src="{{ asset('storage/'.$artikel->gambar) }}"
                     class="img-fluid rounded mb-4 w-100"
                     style="max-height:420px;object-fit:cover;"
                     alt="{{ $artikel->judul }}">
            @endif

            {{-- === Slider Galeri Foto === --}}
            @if($artikel->gambarTambahan->count())
                <div class="mb-4">
                    <h6 class="mb-2">Galeri Foto</h6>
                    <div id="galeriArtikel" class="carousel slide rounded overflow-hidden" data-bs-ride="carousel" style="max-width:400px;">
                        <div class="carousel-inner">
                            @foreach($artikel->gambarTambahan as $i => $foto)
                                <div class="carousel-item @if($i === 0) active @endif">
                                    <img src="{{ asset('storage/'.$foto->path) }}"
                                         class="d-block w-100"
                                         style="height:220px;object-fit:cover;"
                                         alt="Foto galeri {{ $i + 1 }}">
                                </div>
                            @endforeach
                        </div>

                        @if($artikel->gambarTambahan->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#galeriArtikel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Sebelumnya</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#galeriArtikel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Berikutnya</span>
                            </button>
                            <div class="carousel-indicators">
                                @foreach($artikel->gambarTambahan as $i => $foto)
                                    <button type="button" data-bs-target="#galeriArtikel" data-bs-slide-to="{{ $i }}"
                                            class="@if($i === 0) active @endif"
                                            aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                            aria-label="Slide {{ $i + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Thumbnail kecil di bawah slider --}}
                    @if($artikel->gambarTambahan->count() > 1)
                        <div class="d-flex gap-2 mt-2 overflow-auto pb-1">
                            @foreach($artikel->gambarTambahan as $i => $foto)
                                <img src="{{ asset('storage/'.$foto->path) }}"
                                     class="rounded border flex-shrink-0"
                                     style="width:50px;height:50px;object-fit:cover;cursor:pointer;"
                                     data-bs-target="#galeriArtikel"
                                     data-bs-slide-to="{{ $i }}"
                                     alt="Thumbnail {{ $i + 1 }}">
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
            {{-- === END Slider Galeri Foto === --}}

            <div class="lh-lg" style="white-space:pre-line">{{ $artikel->konten }}</div>
            <a href="{{ route('artikel.index') }}" class="btn btn-outline-success mt-4">&larr; Kembali</a>
        </div>

        <div class="col-12 col-lg-4">
            <h6 class="mb-3">Artikel Lainnya</h6>
            <div class="d-flex flex-lg-column flex-row overflow-auto gap-2 pb-2">
                @foreach($lainnya as $l)
                    <a href="{{ route('artikel.show',$l->slug) }}"
                       class="text-decoration-none text-dark flex-shrink-0"
                       style="min-width:220px;">
                        <div class="card card-info p-2 mb-0 mb-lg-2 h-100">
                            <small class="fw-semibold d-block">{{ $l->judul }}</small>
                            <small class="text-muted">{{ optional($l->tanggal_publish)->format('d M Y') }}</small>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection