@extends('layouts.admin')
@section('title', isset($dokumentasi) && $dokumentasi->exists ? 'Edit Dokumentasi' : 'Tambah Dokumentasi')

@section('content')
@php $isEdit = isset($dokumentasi) && $dokumentasi->exists; @endphp

<div class="card card-stat p-4">
    <form method="POST" 
          action="{{ $isEdit ? route('admin.dokumentasi.update', $dokumentasi->id) : route('admin.dokumentasi.store') }}" 
          enctype="multipart/form-data">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="row g-3">
            {{-- Tahun Anggaran --}}
            <div class="col-md-4">
                <label class="form-label">Tahun Anggaran</label>
                <input type="number" name="tahun_anggaran" class="form-control" 
                       value="{{ old('tahun_anggaran', $isEdit ? $dokumentasi->tahun_anggaran : date('Y')) }}" required>
            </div>

            {{-- Item APBDes --}}
            <div class="col-md-8">
                <label class="form-label">Terkait Item APBDes (opsional)</label>
                <select name="apbdes_id" class="form-select">
                    <option value="">-- Umum / Tidak spesifik --</option>
                    @foreach($items as $i)
                        <option value="{{ $i->id }}" 
                            {{ old('apbdes_id', $isEdit ? $dokumentasi->apbdes_id : '') == $i->id ? 'selected' : '' }}>
                            {{ $i->kode }} - {{ $i->uraian }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Judul --}}
            <div class="col-md-6">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" 
                       value="{{ old('judul', $isEdit ? $dokumentasi->judul : '') }}" required>
            </div>

            {{-- Tanggal --}}
            <div class="col-md-6">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" 
                       value="{{ old('tanggal', $isEdit && $dokumentasi->tanggal ? $dokumentasi->tanggal->format('Y-m-d') : '') }}">
            </div>

            {{-- Deskripsi --}}
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $isEdit ? $dokumentasi->deskripsi : '') }}</textarea>
            </div>

            {{-- ============================================ --}}
            {{-- Upload Foto/Gambar --}}
            {{-- ============================================ --}}
            <div class="col-12">
                <label class="form-label">Foto / Gambar Dokumentasi</label>
                <p class="text-muted small mb-2">
                    Bisa unggah beberapa foto sekaligus (tidak terbatas jumlahnya) — cocok untuk foto progres
                    pembangunan, kegiatan, atau bukti fisik lainnya. Format: JPG, JPEG, PNG, maksimal 5MB per file.
                </p>
                <div id="dropzoneFoto" class="position-relative border rounded-3 p-4 text-center" style="border-style: dashed !important; background: #f8fafc; transition: background .2s;">
                    <div style="pointer-events: none;">
                        <i class="bi bi-images" style="font-size: 2rem; color: #94a3b8;"></i>
                        <p class="mb-1 mt-2 fw-semibold">Klik untuk pilih foto, atau tarik &amp; letakkan di sini</p>
                        <p class="text-muted small mb-0">Boleh pilih banyak foto sekaligus (3, 4, 5, atau lebih)</p>
                    </div>
                    <input
                        type="file"
                        name="foto[]"
                        id="fotoInput"
                        accept=".jpg,.jpeg,.png"
                        multiple
                        class="position-absolute top-0 start-0 w-100 h-100"
                        style="opacity: 0; cursor: pointer;">
                </div>
                <ul id="fotoList" class="list-group mt-3"></ul>
                @error('foto.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- ============================================ --}}
            {{-- Upload Dokumen (PDF/Word) --}}
            {{-- ============================================ --}}
            <div class="col-12">
                <label class="form-label">Dokumen (RAB, Laporan, dsb.)</label>
                <p class="text-muted small mb-2">
                    Untuk dokumen non-foto seperti RAB atau laporan. Bisa unggah beberapa file sekaligus.
                    Format: PDF, DOC, atau DOCX, maksimal 5MB per file.
                </p>
                <div id="dropzoneDokumen" class="position-relative border rounded-3 p-4 text-center" style="border-style: dashed !important; background: #f8fafc; transition: background .2s;">
                    <div style="pointer-events: none;">
                        <i class="bi bi-file-earmark-text" style="font-size: 2rem; color: #94a3b8;"></i>
                        <p class="mb-1 mt-2 fw-semibold">Klik untuk pilih dokumen, atau tarik &amp; letakkan di sini</p>
                        <p class="text-muted small mb-0">Boleh pilih beberapa dokumen sekaligus</p>
                    </div>
                    <input
                        type="file"
                        name="dokumen[]"
                        id="dokumenInput"
                        accept=".pdf,.doc,.docx"
                        multiple
                        class="position-absolute top-0 start-0 w-100 h-100"
                        style="opacity: 0; cursor: pointer;">
                </div>
                <ul id="dokumenList" class="list-group mt-3"></ul>
                @error('dokumen.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- ============================================ --}}
            {{-- File yang sudah ada (mode edit), dipisah per jenis --}}
            {{-- ============================================ --}}
            @if($isEdit && $dokumentasi->files->count())
                @php
                    $fotoLama = $dokumentasi->files->filter(fn($f) => in_array(strtolower(pathinfo($f->file, PATHINFO_EXTENSION)), ['jpg','jpeg','png']));
                    $dokumenLama = $dokumentasi->files->filter(fn($f) => in_array(strtolower(pathinfo($f->file, PATHINFO_EXTENSION)), ['pdf','doc','docx']));
                @endphp

                @if($fotoLama->count())
                    <div class="col-12">
                        <label class="form-label fw-semibold mb-2">
                            <i class="bi bi-images me-1"></i> Foto yang sudah diunggah ({{ $fotoLama->count() }}):
                        </label>
                        <div class="row g-2">
                            @foreach($fotoLama as $file)
                                <div class="col-6 col-md-3">
                                    <div class="card position-relative border">
                                        <img src="{{ asset('storage/'.$file->file) }}"
                                             class="card-img-top"
                                             style="height:120px;object-fit:cover;cursor:pointer;"
                                             onclick="window.open('{{ asset('storage/'.$file->file) }}', '_blank')">
                                        <div class="card-body p-2">
                                            <p class="small text-muted mb-1 text-truncate" title="{{ basename($file->file) }}">
                                                {{ basename($file->file) }}
                                            </p>
                                            <form action="{{ route('admin.dokumentasi.destroyFile', [$dokumentasi->id, $file->id]) }}"
                                                  method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($dokumenLama->count())
                    <div class="col-12">
                        <label class="form-label fw-semibold mb-2">
                            <i class="bi bi-file-earmark-text me-1"></i> Dokumen yang sudah diunggah ({{ $dokumenLama->count() }}):
                        </label>
                        <div class="row g-2">
                            @foreach($dokumenLama as $file)
                                @php $ext = strtolower(pathinfo($file->file, PATHINFO_EXTENSION)); @endphp
                                <div class="col-6 col-md-3">
                                    <div class="card position-relative border">
                                        <div class="p-3 text-center bg-light">
                                            @if($ext === 'pdf')
                                                <i class="bi bi-file-earmark-pdf display-6 text-danger"></i>
                                                <p class="small text-muted mb-0 mt-1">PDF</p>
                                            @else
                                                <i class="bi bi-file-earmark-word display-6 text-primary"></i>
                                                <p class="small text-muted mb-0 mt-1">Word</p>
                                            @endif
                                        </div>
                                        <div class="card-body p-2">
                                            <p class="small text-muted mb-1 text-truncate" title="{{ basename($file->file) }}">
                                                {{ basename($file->file) }}
                                            </p>
                                            <form action="{{ route('admin.dokumentasi.destroyFile', [$dokumentasi->id, $file->id]) }}"
                                                  method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <p class="text-muted small col-12 mb-0">
                    <i class="bi bi-info-circle"></i>
                    Unggah file baru di atas untuk menambah, atau klik tombol "Hapus" untuk menghapus file lama.
                </p>
            @endif

            @error('file')
                <div class="col-12 text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-1"></i>
                {{ $isEdit ? 'Perbarui Dokumentasi' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.dokumentasi.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>Batal
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function setupDropzone(dropzoneId, inputId, listId, iconClass) {
        const dropzone = document.getElementById(dropzoneId);
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);

        function formatSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }

        function renderList() {
            list.innerHTML = '';
            const files = Array.from(input.files);

            if (files.length === 0) {
                list.style.display = 'none';
                return;
            }
            list.style.display = 'block';

            files.forEach((file, index) => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `
                    <span>
                        <i class="bi ${iconClass} me-2"></i>
                        <strong>${file.name}</strong>
                        <span class="text-muted small ms-2">(${formatSize(file.size)})</span>
                        <span class="badge bg-info ms-2">Baru</span>
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-remove="${index}" title="Batalkan unggah file ini">
                        <i class="bi bi-x-lg"></i>
                    </button>
                `;
                list.appendChild(li);
            });
        }

        function removeFile(index) {
            const dt = new DataTransfer();
            Array.from(input.files).forEach((f, i) => {
                if (i !== index) dt.items.add(f);
            });
            input.files = dt.files;
            renderList();
        }

        input.addEventListener('change', renderList);

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.style.background = '#ecfdf5';
        });

        ['dragleave', 'drop'].forEach(evt => {
            dropzone.addEventListener(evt, () => {
                dropzone.style.background = '#f8fafc';
            });
        });

        dropzone.addEventListener('click', (e) => {
            if (e.target !== input) input.click();
        });

        list.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-remove]');
            if (btn) removeFile(parseInt(btn.dataset.remove, 10));
        });

        renderList();
    }

    setupDropzone('dropzoneFoto', 'fotoInput', 'fotoList', 'bi-image text-success');
    setupDropzone('dropzoneDokumen', 'dokumenInput', 'dokumenList', 'bi-file-earmark-text text-primary');
</script>
@endpush
@endsection