{{-- Partial ini dipanggil per-item di index.blade.php admin.
     Wajib dikirim: $item (model Apbdes, sebaiknya sudah eager load rab.files & realisasi.files) --}}
<div class="modal fade" id="modalDok{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kelola Dokumentasi — {{ $item->kode }} {{ $item->uraian }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <ul class="nav nav-tabs" id="tabDok{{ $item->id }}" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#rab{{ $item->id }}" type="button">
                            RAB
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#real{{ $item->id }}" type="button">
                            Dokumentasi Realisasi
                        </button>
                    </li>
                </ul>

                <div class="tab-content pt-3">
                    {{-- ============== TAB RAB ============== --}}
                    <div class="tab-pane fade show active" id="rab{{ $item->id }}">

                        @forelse($item->rab as $r)
                            <div class="border rounded p-2 mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong class="small">{{ $r->judul }}</strong>
                                        @if($r->deskripsi)
                                            <p class="small text-muted mb-1">{{ $r->deskripsi }}</p>
                                        @endif
                                    </div>
                                    <form action="{{ route('admin.dokumentasi.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus seluruh entri RAB ini beserta filenya?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus entri ini"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach($r->files as $file)
                                        <div class="position-relative" style="width:70px;">
                                            @if($file->tipe === 'pdf')
                                                <a href="{{ asset('storage/'.$file->file) }}" target="_blank" class="d-block text-center border rounded p-1">
                                                    <i class="bi bi-file-earmark-pdf text-danger fs-4"></i>
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/'.$file->file) }}" target="_blank">
                                                    <img src="{{ asset('storage/'.$file->file) }}" class="rounded" style="width:70px;height:70px;object-fit:cover;">
                                                </a>
                                            @endif
                                            <form action="{{ route('admin.dokumentasi.file.destroy', [$r->id, $file->id]) }}" method="POST" class="position-absolute top-0 end-0" onsubmit="return confirm('Hapus file ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger p-0 px-1" style="font-size:10px;line-height:1.4;">×</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small">Belum ada dokumen RAB.</p>
                        @endforelse

                        <hr>
                        <form action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="apbdes_id" value="{{ $item->id }}">
                            <input type="hidden" name="jenis" value="rab">
                            <div class="mb-2">
                                <label class="form-label small">Judul</label>
                                <input type="text" name="judul" class="form-control form-control-sm" placeholder="cth: RAB Siltap Januari 2025" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Deskripsi (opsional)</label>
                                <textarea name="deskripsi" class="form-control form-control-sm" rows="2"></textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Upload File (PDF/Gambar, bisa lebih dari satu)</label>
                                <input type="file" name="files[]" class="form-control form-control-sm" multiple accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                            </div>
                            <button class="btn btn-sm btn-success"><i class="bi bi-upload me-1"></i>Upload RAB</button>
                        </form>
                    </div>

                    {{-- ============== TAB REALISASI ============== --}}
                    <div class="tab-pane fade" id="real{{ $item->id }}">

                        @forelse($item->realisasi as $d)
                            <div class="border rounded p-2 mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong class="small">{{ $d->judul }}</strong>
                                        @if($d->deskripsi)
                                            <p class="small text-muted mb-1">{{ $d->deskripsi }}</p>
                                        @endif
                                        <p class="small text-muted mb-1">{{ optional($d->tanggal)->format('d M Y') }}</p>
                                    </div>
                                    <form action="{{ route('admin.dokumentasi.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Hapus seluruh entri dokumentasi ini beserta filenya?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus entri ini"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach($d->files as $file)
                                        <div class="position-relative" style="width:70px;">
                                            @if($file->tipe === 'pdf')
                                                <a href="{{ asset('storage/'.$file->file) }}" target="_blank" class="d-block text-center border rounded p-1">
                                                    <i class="bi bi-file-earmark-pdf text-danger fs-4"></i>
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/'.$file->file) }}" target="_blank">
                                                    <img src="{{ asset('storage/'.$file->file) }}" class="rounded" style="width:70px;height:70px;object-fit:cover;">
                                                </a>
                                            @endif
                                            <form action="{{ route('admin.dokumentasi.file.destroy', [$r->id ?? $d->id, $file->id]) }}" method="POST" class="position-absolute top-0 end-0" onsubmit="return confirm('Hapus file ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger p-0 px-1" style="font-size:10px;line-height:1.4;">×</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small">Belum ada dokumentasi realisasi.</p>
                        @endforelse

                        <hr>
                        <form action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="apbdes_id" value="{{ $item->id }}">
                            <input type="hidden" name="jenis" value="realisasi">
                            <div class="mb-2">
                                <label class="form-label small">Judul</label>
                                <input type="text" name="judul" class="form-control form-control-sm" placeholder="cth: Pengerjaan Jalan Dusun Timur" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Deskripsi (opsional)</label>
                                <textarea name="deskripsi" class="form-control form-control-sm" rows="2"></textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Upload Foto/PDF (bisa lebih dari satu)</label>
                                <input type="file" name="files[]" class="form-control form-control-sm" multiple accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                            </div>
                            <button class="btn btn-sm btn-success"><i class="bi bi-upload me-1"></i>Upload Dokumentasi</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>