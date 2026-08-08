@extends('layouts.app')
@section('title','Artikel & Berita')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Artikel &amp; Berita Desa</h2>
    <div class="row g-4">
        @forelse($artikels as $a)
            <div class="col-md-4">
                <div class="card card-info h-100">
                    @if($a->gambar)
                        <img src="{{ asset('storage/'.$a->gambar) }}" class="card-img-top" style="height:180px;object-fit:cover;border-radius:16px 16px 0 0;">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-success-subtle text-success mb-2">{{ $a->kategori ?? 'Berita' }}</span>
                        <h6>{{ $a->judul }}</h6>
                        <p class="small text-muted">{{ optional($a->tanggal_publish)->format('d M Y') }}</p>
                        <a href="{{ route('artikel.show',$a->slug) }}" class="btn btn-sm btn-success">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada artikel.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $artikels->links() }}</div>
</div>
@endsection
