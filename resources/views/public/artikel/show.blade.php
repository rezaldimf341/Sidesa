@extends('layouts.app')
@section('title', $artikel->judul)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <span class="badge bg-success-subtle text-success mb-2">{{ $artikel->kategori ?? 'Berita' }}</span>
            <h2>{{ $artikel->judul }}</h2>
            <p class="text-muted">{{ optional($artikel->tanggal_publish)->format('d M Y') }} &middot; {{ $artikel->dilihat }}x dilihat</p>
            @if($artikel->gambar)
                <img src="{{ asset('storage/'.$artikel->gambar) }}" class="img-fluid rounded mb-4">
            @endif
            <div style="white-space:pre-line">{{ $artikel->konten }}</div>
            <a href="{{ route('artikel.index') }}" class="btn btn-outline-success mt-4">&larr; Kembali</a>
        </div>
        <div class="col-md-4">
            <h6>Artikel Lainnya</h6>
            @foreach($lainnya as $l)
                <a href="{{ route('artikel.show',$l->slug) }}" class="text-decoration-none text-dark">
                    <div class="card card-info p-2 mb-2">
                        <small class="fw-semibold">{{ $l->judul }}</small>
                        <small class="text-muted">{{ optional($l->tanggal_publish)->format('d M Y') }}</small>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
