@extends('layouts.admin')
@section('title', 'Tambah Data APBDes')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
    .card-modern {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        background: #ffffff;
    }
    
    .nav-pills .nav-link {
        border-radius: 10px;
        color: #6c757d;
        font-weight: 600;
        padding: 10px 20px;
    }
    
    .nav-pills .nav-link.active {
        background-color: #0f7a45;
        color: #ffffff;
    }

    .upload-drag-area {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        background-color: #f8fafc;
        padding: 40px 20px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .upload-drag-area:hover {
        border-color: #0f7a45;
        background-color: #f0fdf4;
    }

    .file-icon-box {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
</style>
@endpush

@section('content')

<!-- Header Bar -->
<div class="card card-modern p-3 mb-4">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Tambah Data APBDes</h4>
            <p class="text-muted small mb-0">Impor data secara otomatis melalui berkas atau isi formulir manual.</p>
        </div>
        <a href="{{ route('admin.apbdes.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<!-- Nav Tabs Pilihan Metode Input -->
<ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active d-flex align-items-center gap-2" id="pills-import-tab" data-bs-toggle="pill" data-bs-target="#pills-import" type="button" role="tab">
            <i class="bi bi-file-earmark-arrow-up fs-5"></i> Upload Berkas (Excel / PDF / Word)
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link d-flex align-items-center gap-2" id="pills-manual-tab" data-bs-toggle="pill" data-bs-target="#pills-manual" type="button" role="tab">
            <i class="bi bi-pencil-square fs-5"></i> Input Manual
        </button>
    </li>
</ul>

<div class="tab-content" id="pills-tabContent">
    
    <!-- TAB 1: UPLOAD DOKUMEN (EXCEL, PDF, WORD) -->
    <div class="tab-pane fade show active" id="pills-import" role="tabpanel">
        <div class="card card-modern p-4">
            <form action="{{ route('admin.apbdes.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tahun Anggaran Target</label>
                        <input type="number" name="tahun_anggaran" class="form-control" value="{{ old('tahun_anggaran', date('Y')) }}" required>
                    </div>
                </div>

                <!-- Drag & Drop File Container -->
                <div class="upload-drag-area mb-3" id="dropArea" onclick="document.getElementById('fileInput').click()">
                    <div class="file-icon-box">
                        <i class="bi bi-file-earmark-excel text-success me-2"></i>
                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                        <i class="bi bi-file-earmark-word text-primary"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Klik atau seret file ke area ini untuk mengunggah</h6>
                    <p class="text-muted small mb-2">Format yang didukung: <strong>.xlsx, .xls, .csv, .pdf, .docx, .doc</strong> (Maks. 10MB)</p>
                    <span class="btn btn-sm btn-outline-success rounded-pill px-3" id="fileNamePreview">Pilih File</span>
                    
                    <input type="file" name="file_apbdes" id="fileInput" class="d-none" accept=".xlsx, .xls, .csv, .pdf, .doc, .docx" required onchange="previewFile(this)">
                </div>

                <div class="alert alert-info border-0 rounded-3 d-flex align-items-center gap-2 small">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <div>
                        <strong>Catatan:</strong> Pastikan format kolom pada berkas sesuai dengan ketentuan (Kode, Uraian, Jumlah, Jenis, Level, Parent).
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success px-4 rounded-pill">
                        <i class="bi bi-upload me-1"></i> Impor Data APBDes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 2: FORM INPUT MANUAL -->
    <div class="tab-pane fade" id="pills-manual" role="tabpanel">
        <div class="card card-modern p-4">
            <form method="POST" action="{{ route('admin.apbdes.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tahun Anggaran</label>
                        <input type="number" name="tahun_anggaran" class="form-control" value="{{ old('tahun_anggaran', date('Y')) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Kode</label>
                        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" placeholder="cth: 5.1.13" value="{{ old('kode') }}" required>
                        @error('kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Uraian</label>
                        <input type="text" name="uraian" class="form-control" placeholder="Nama Akun / Kegiatan" value="{{ old('uraian') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jumlah (Rp)</label>
                        <input type="number" step="0.01" name="jumlah" class="form-control" placeholder="0" value="{{ old('jumlah') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jenis</label>
                        <select name="jenis" class="form-select" required>
                            <option value="pendapatan" {{ old('jenis')=='pendapatan'?'selected':'' }}>Pendapatan</option>
                            <option value="belanja" {{ old('jenis')=='belanja'?'selected':'' }}>Belanja</option>
                            <option value="pembiayaan" {{ old('jenis')=='pembiayaan'?'selected':'' }}>Pembiayaan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Level</label>
                        <select name="level" class="form-select" required>
                            <option value="1" {{ old('level')=='1'?'selected':'' }}>1 - Kategori Utama</option>
                            <option value="2" {{ old('level')=='2'?'selected':'' }}>2 - Bidang / Sub Kategori</option>
                            <option value="3" {{ old('level')=='3'?'selected':'' }}>3 - Rincian Kegiatan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Induk Data (Parent)</label>
                        <select name="parent_id" class="form-select">
                            <option value="">-- Tidak ada (kategori utama) --</option>
                            @foreach($induk as $i)
                                <option value="{{ $i->id }}" {{ old('parent_id')==$i->id?'selected':'' }}>{{ $i->kode }} - {{ $i->uraian }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Catatan tambahan..." value="{{ old('keterangan') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control" value="{{ old('urutan', 0) }}">
                    </div>
                </div>

                <div class="mt-4 pt-2">
                    <button type="submit" class="btn btn-success px-4 rounded-pill">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                    <a href="{{ route('admin.apbdes.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">Batal</a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    function previewFile(input) {
        const previewBtn = document.getElementById('fileNamePreview');
        if (input.files && input.files[0]) {
            previewBtn.innerText = "Terpilih: " + input.files[0].name;
            previewBtn.classList.remove('btn-outline-success');
            previewBtn.classList.add('btn-success');
        }
    }
</script>
@endpush