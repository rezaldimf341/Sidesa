{{-- Partial ini dipanggil untuk setiap item (bidang / rincian) APBDes.
     Wajib dikirim variable: $item (model Apbdes dengan relasi rab.files & dokumentasi.files sudah di-eager load) --}}
<div class="modal fade" id="modalItem{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $item->kode }} - {{ $item->uraian }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-end fw-semibold text-success mb-4">
                    Rp {{ number_format($item->jumlah,0,',','.') }}
                </p>

                {{-- ================= RAB ================= --}}
                <h6 class="mb-3"><i class="bi bi-file-earmark-text me-1"></i>RAB (Rencana Anggaran Biaya)</h6>
                @if($item->rab->isEmpty())
                    <p class="text-muted small mb-4">Belum ada dokumen RAB untuk item ini.</p>
                @else
                    @foreach($item->rab as $r)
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

                <hr class="my-4">

                {{-- ================= DOKUMENTASI ================= --}}
                <h6 class="mb-3"><i class="bi bi-images me-1"></i>Dokumentasi Realisasi</h6>
                @if($item->realisasi->isEmpty())
                    <p class="text-muted small mb-0">Belum ada dokumentasi realisasi untuk item ini.</p>
                @else
                    @foreach($item->realisasi as $d)
                        <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <h6 class="mb-1">{{ $d->judul }}</h6>
                            @if($d->deskripsi)
                                <p class="small text-muted mb-1">{{ $d->deskripsi }}</p>
                            @endif
                            <p class="small text-muted mb-2">{{ optional($d->tanggal)->format('d M Y') }}</p>

                            @if($d->files->isEmpty())
                                <p class="text-muted small mb-0">Tidak ada file untuk dokumentasi ini.</p>
                            @else
                                <div class="row g-3">
                                    @foreach($d->files as $file)
                                        <div class="col-6 col-md-3">
                                            @if(str_ends_with($file->file, '.pdf'))
                                                <a href="{{ asset('storage/'.$file->file) }}" target="_blank"
                                                   class="d-block text-center p-3 border rounded text-decoration-none">
                                                    <i class="bi bi-file-earmark-pdf display-6 text-danger d-block mb-1"></i>
                                                    <span class="small text-dark">Buka PDF</span>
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
        </div>
    </div>
</div>