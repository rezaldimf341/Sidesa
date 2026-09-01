@extends('layouts.app')
@section('title','Artikel & Berita')

@section('content')
<div class="container my-4 my-md-5 px-3 px-md-4">
    <h2 class="mb-4 fs-3 fs-md-2">Artikel &amp; Berita Desa</h2>
    <div class="row g-3 g-md-4">
        @forelse($artikels as $a)
            <div class="col-6 col-md-4">
                <div class="card card-info h-100">
                    @if($a->gambar)
                        <img src="{{ asset('storage/'.$a->gambar) }}"
                             class="card-img-top"
                             style="aspect-ratio:16/10;height:auto;object-fit:cover;border-radius:16px 16px 0 0;"
                             loading="lazy"
                             alt="{{ $a->judul }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-success-subtle text-success mb-2 align-self-start">{{ $a->kategori ?? 'Berita' }}</span>
                        <h6 class="mb-1">{{ $a->judul }}</h6>
                        <p class="small text-muted mb-3">{{ optional($a->tanggal_publish)->format('d M Y') }}</p>
                        <a href="{{ route('artikel.show',$a->slug) }}" class="btn btn-sm btn-success mt-auto">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada artikel.</p>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $artikels->links() }}</div>
</div>
@endsection