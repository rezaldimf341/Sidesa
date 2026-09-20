@extends('layouts.app')
@section('title','Dokumentasi Realisasi APBDes')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">Dokumentasi Realisasi APBDes {{ $tahun }}</h2>
        <form method="GET" class="d-flex">
            <select name="tahun" class="form-select" onchange="this.form.submit()">
                @foreach($tahunTersedia as $t)
                    <option value="{{ $t }}" {{ (string)$tahun === (string)$t ? 'selected':'' }}>Tahun {{ $t }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($apbdesId && $itemTerpilih)
        <div class="alert alert-success d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <span>
                <i class="bi bi-funnel me-1"></i>
                Menampilkan dokumentasi untuk: <strong>{{ $itemTerpilih->kode }} - {{ $itemTerpilih->uraian }}</strong>
            </span>
            <a href="{{ route('dokumentasi') }}?tahun={{ $tahun }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>Lihat Semua
            </a>
        </div>

        {{-- ✅ Bagian RAB — langsung tampil di atas untuk item yang dipilih --}}
        <div class="card card-info p-3 mb-5">
            <h5 class="mb-3"><i class="bi bi-file-earmark-text me-1"></i>RAB (Rencana Anggaran Biaya)</h5>

            @if($rab->isEmpty())
                <p class="text-muted small mb-0">Belum ada dokumen RAB untuk item ini.</p>
            @else
                @foreach($rab as $r)
                    <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <h6 class="mb-1">{{ $r->judul }}</h6>
                        @if($r->deskripsi)
                            <p class="small text-muted mb-2">{{ $r->deskripsi }}</p>
                        @endif

                        @if($r->files->isEmpty())
                            <p class="text-muted small mb-0">Tidak ada file RAB.</p>
                        @else
                            <div class="row g-3">
                                @foreach($r->files as $file)
                                    <div class="col-6 col-md-3">
                                        @if(str_ends_with($file->file, '.pdf'))
                                            <a href="{{ asset('storage/'.$file->file) }}" target="_blank"
                                               class="d-block text-center p-3 border rounded text-decoration-none">
                                                <i class="bi bi-file-earmark-pdf display-6 text-danger d-block mb-1"></i>
                                                <span class="small text-dark">Buka RAB (PDF)</span>
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/'.$file->file) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$file->file) }}"
                                                     class="img-fluid rounded"
                                                     style="height:110px;width:100%;object-fit:cover;">
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    @endif

    <h5 class="mb-3">Dokumentasi Realisasi</h5>
    <div class="row g-4">
        @forelse($dokumentasi as $d)
            @php
                $firstFile = $d->files->first();
                $totalFiles = $d->files->count();
            @endphp
            <div class="col-md-4">
                {{-- ✅ Seluruh card jadi tombol pembuka modal galeri --}}
                <div class="card card-info h-100" role="button" data-bs-toggle="modal" data-bs-target="#modalDok{{ $d->id }}">
                    @if($firstFile && str_ends_with($firstFile->file, '.pdf'))
                        <div class="p-4 text-center position-relative">
                            <i class="bi bi-file-earmark-pdf display-4 text-danger"></i>
                            @if($totalFiles > 1)
                                <span class="badge bg-secondary position-absolute top-0 end-0 m-2">
                                    +{{ $totalFiles - 1 }} file lainnya
                                </span>
                            @endif
                        </div>
                    @elseif($firstFile)
                        <div class="position-relative">
                            <img src="{{ asset('storage/'.$firstFile->file) }}" class="card-img-top" style="height:200px;object-fit:cover;border-radius:16px 16px 0 0;">
                            @if($totalFiles > 1)
                                <span class="badge bg-dark position-absolute top-0 end-0 m-2">
                                    <i class="bi bi-images me-1"></i>{{ $totalFiles }} file
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-image display-4"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <h6>{{ $d->judul }}</h6>
                        @if($d->apbdes)
                            <span class="badge bg-success-subtle text-success mb-2">{{ $d->apbdes->kode }} - {{ \Illuminate\Support\Str::limit($d->apbdes->uraian, 30) }}</span>
                        @endif
                        <p class="small">{{ $d->deskripsi }}</p>
                        <p class="small text-muted mb-0">{{ optional($d->tanggal)->format('d M Y') }}</p>
                        @if($totalFiles > 0)
                            <p class="small text-primary mt-2 mb-0">
                                <i class="bi bi-eye me-1"></i>Klik untuk lihat {{ $totalFiles > 1 ? 'semua file' : 'file' }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ✅ Modal galeri: menampilkan semua file milik dokumentasi ini --}}
            <div class="modal fade" id="modalDok{{ $d->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $d->judul }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @if($d->apbdes)
                                <span class="badge bg-success-subtle text-success mb-2">{{ $d->apbdes->kode }} - {{ $d->apbdes->uraian }}</span>
                            @endif
                            <p class="small text-muted">{{ $d->deskripsi }}</p>
                            <p class="small text-muted">{{ optional($d->tanggal)->format('d M Y') }}</p>

                            @if($d->files->count())
                                <div class="row g-3 mt-1">
                                    @foreach($d->files as $file)
                                        <div class="col-6 col-md-4">
               1                             @if(str_ends_with($file->file, '.pdf'))
                                                {{-- PDF: buka di tab baru --}}
                                                <a href="{{ asset('storage/'.$file->file) }}" target="_blank"
                                                   class="d-block text-center p-3 border rounded text-decoration-none">
                                                    <i class="bi bi-file-earmark-pdf display-6 text-danger d-block mb-1"></i>
                                                    <span class="small text-dark">Buka PDF</span>
                                                </a>
                                            @else
                                                {{-- Gambar: klik untuk buka ukuran penuh di tab baru --}}
                                                <a href="{{ asset('storage/'.$file->file) }}" target="_blank">
                                                    <img src="{{ asset('storage/'.$file->file) }}"
                                                         class="img-fluid rounded"
                                                         style="height:110px;width:100%;object-fit:cover;">
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted small mb-0">Tidak ada file untuk dokumentasi ini.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada dokumentasi realisasi untuk tahun ini.</p>
        @endforelse
    </div>
</div>
@endsection