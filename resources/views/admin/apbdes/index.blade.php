@extends('layouts.admin')
@section('title','Kelola APBDes')

@push('styles')
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .card-modern {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        background: #ffffff;
    }

    .table-apbdes {
        border-collapse: separate;
        border-spacing: 0 4px;
    }

    .table-apbdes tbody tr {
        transition: all 0.2s ease;
        border-radius: 8px;
    }

    .table-apbdes tbody tr:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transform: scale(1.002);
    }

    .row-level-1 {
        background-color: #e8f5e9 !important;
        font-weight: 700;
        border-left: 4px solid #2e7d32;
        color: #1b5e20;
    }

    .row-level-2 {
        background-color: #f8f9fa !important;
        font-weight: 600;
        border-left: 4px solid #9e9e9e;
        color: #37474f;
    }

    .row-level-3 {
        background-color: #ffffff !important;
        color: #4f4f4f;
    }

    .btn-action-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-action-icon:hover {
        transform: translateY(-2px);
    }

    .tree-indent {
        color: #b0bec5;
        font-family: monospace;
        margin-right: 4px;
    }

    .badge-soft-success { background: #e8f5e9; color: #2e7d32; }
    .badge-soft-danger { background: #ffebee; color: #c62828; }
    .badge-soft-info { background: #e3f2fd; color: #1565c0; }
    .badge-soft-secondary { background: #f5f5f5; color: #616161; }
</style>
@endpush

@section('content')

<!-- Header & Filter Bar -->
<div class="card card-modern p-3 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Kelola Data APBDes</h4>
            <p class="text-muted small mb-0">Atur rincian pendapatan, belanja, pembiayaan, serta lampiran dokumentasi.</p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Filter Tahun -->
            <form method="GET" class="d-flex align-items-center me-md-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-event text-success"></i></span>
                    <select name="tahun" class="form-select form-select-sm border-0 bg-light fw-bold text-success shadow-none cursor-pointer" onchange="this.form.submit()">
                        @foreach($tahunTersedia as $t)
                            <option value="{{ $t }}" {{ (string)$tahun === (string)$t ? 'selected':'' }}>Tahun {{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <!-- Tombol Ekspor Data -->
            <div class="dropdown">
                <button type="button" class="btn btn-outline-primary btn-sm px-3 rounded-pill shadow-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-download me-1"></i> Ekspor Data
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.apbdes.export.excel', ['tahun' => $tahun]) }}">
                            <i class="bi bi-file-earmark-excel text-success me-2"></i> Ekspor ke Excel (.xlsx)
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.apbdes.export.pdf', ['tahun' => $tahun]) }}">
                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i> Ekspor ke PDF
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Tombol Impor Berkas -->
            <button type="button" class="btn btn-outline-success btn-sm px-3 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImportApbdes">
                <i class="bi bi-file-earmark-arrow-up me-1"></i> Impor dari Berkas
            </button>

            <!-- Tombol Hapus Data per Tahun -->
            <button type="button" class="btn btn-outline-danger btn-sm px-3 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalHapusTahun">
                <i class="bi bi-trash3 me-1"></i> Hapus Data per Tahun
            </button>

            <!-- Tombol Tambah Data -->
            <a href="{{ route('admin.apbdes.create') }}" class="btn btn-success btn-sm px-3 rounded-pill shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Data APBDes
            </a>
        </div>
    </div>
</div>

<!-- Alert Flash Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div>{{ session('error') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Tabel Utama APBDes -->
<div class="card card-modern p-3">
    <div class="table-responsive">
        <table class="table table-hover table-apbdes align-middle mb-0">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th style="width: 120px;">Kode</th>
                    <th>Uraian Account</th>
                    <th class="text-end" style="width: 180px;">Jumlah (Rp)</th>
                    <th class="text-center" style="width: 120px;">Jenis</th>
                    <th>Keterangan</th>
                    <th class="text-center" style="width: 120px;">Dokumentasi</th>
                    <th class="text-end" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($items as $item)
                @php
                    $rowClass = 'row-level-3';
                    if($item->level == 1) $rowClass = 'row-level-1';
                    elseif($item->level == 2) $rowClass = 'row-level-2';

                    $jenisClass = 'badge-soft-secondary';
                    if(strtolower($item->jenis) == 'pendapatan') $jenisClass = 'badge-soft-success';
                    elseif(strtolower($item->jenis) == 'belanja') $jenisClass = 'badge-soft-danger';
                    elseif(strtolower($item->jenis) == 'pembiayaan') $jenisClass = 'badge-soft-info';

                    $totalDok = ($item->rab->count() ?? 0) + ($item->realisasi->count() ?? 0);

                    $bolehDokumentasi = strtolower($item->jenis) === 'belanja' && $item->level >= 3;
                @endphp

                <tr class="{{ $rowClass }}">
                    <td class="font-monospace fs-7">{{ $item->kode }}</td>

                    <td>
                        <div style="padding-left: {{ ($item->level - 1) * 20 }}px;">
                            @if($item->level > 1)
                                <span class="tree-indent">└─</span>
                            @endif
                            <span>{{ $item->uraian }}</span>
                        </div>
                    </td>

                    <td class="text-end font-monospace fw-semibold">
                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>

                    <td class="text-center">
                        <span class="badge {{ $jenisClass }} rounded-pill px-2 py-1 small fw-bold">
                            {{ ucfirst($item->jenis) }}
                        </span>
                    </td>

                    <td class="text-muted small">
                        {{ $item->keterangan ?? '-' }}
                    </td>

                    <td class="text-center">
                        @if($bolehDokumentasi)
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-1" data-bs-toggle="modal" data-bs-target="#modalDok{{ $item->id }}" title="Kelola RAB & Dokumentasi">
                                <i class="bi bi-images me-1"></i>
                                @if($totalDok > 0)
                                    <span class="badge bg-success rounded-pill ms-1">{{ $totalDok }}</span>
                                @else
                                    <span class="small text-muted" style="font-size: 0.75rem;">0</span>
                                @endif
                            </button>
                        @else
                            <span class="text-muted small">&mdash;</span>
                        @endif
                    </td>

                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('admin.apbdes.edit', $item->id) }}" class="btn btn-action-icon btn-outline-primary" title="Edit Data">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.apbdes.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action-icon btn-outline-danger" title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            <h6 class="fw-bold mb-1">Belum Ada Data APBDes</h6>
                            <p class="small mb-0">Silakan tambahkan data anggaran untuk tahun {{ $tahun }}.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Render Modal Kelola Dokumentasi (hanya untuk item Belanja level detail) --}}
@foreach($items as $item)
    @if(strtolower($item->jenis) === 'belanja' && $item->level >= 3)
        @include('admin.apbdes.partials._modal_kelola_dokumentasi', ['item' => $item])
    @endif
@endforeach

{{-- Modal Impor Data APBDes dari Berkas (Excel / PDF / Word) --}}
<div class="modal fade" id="modalImportApbdes" tabindex="-1" aria-labelledby="modalImportApbdesLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('admin.apbdes.import') }}" method="POST" enctype="multipart/form-data" id="formImportApbdes">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalImportApbdesLabel">
                        <i class="bi bi-file-earmark-arrow-up text-success me-1"></i> Impor Data APBDes dari Berkas
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Tahun Anggaran Target</label>
                            <input type="number" name="tahun_anggaran" class="form-control"
                                   value="{{ old('tahun_anggaran', $tahun) }}" required>
                        </div>
                    </div>

                    <!-- Link Unduh Template Excel & Word -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label fw-semibold mb-0">Berkas Impor</label>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('admin.apbdes.template.excel') }}" class="small text-success fw-semibold text-decoration-none">
                                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Template Excel
                            </a>
                            <a href="{{ route('admin.apbdes.template.word') }}" class="small text-primary fw-semibold text-decoration-none">
                                <i class="bi bi-file-earmark-word me-1"></i> Unduh Template Word
                            </a>
                        </div>
                    </div>

                    <!-- Drag & Drop File Container -->
                    <div class="upload-drag-area mb-3" id="dropAreaIndex" onclick="document.getElementById('fileInputIndex').click()">
                        <div class="file-icon-box">
                            <i class="bi bi-file-earmark-excel text-success me-2"></i>
                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                            <i class="bi bi-file-earmark-word text-primary"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Klik atau seret file ke area ini untuk mengunggah</h6>
                        <p class="text-muted small mb-2">Format yang didukung: <strong>.xlsx, .xls, .csv, .pdf, .docx, .doc</strong> (Maks. 10MB)</p>
                        <span class="btn btn-sm btn-outline-success rounded-pill px-3" id="fileNamePreviewIndex">Pilih File</span>

                        <input type="file" name="file_apbdes" id="fileInputIndex" class="d-none"
                               accept=".xlsx,.xls,.csv,.pdf,.doc,.docx" required
                               onchange="previewFileIndex(this)">
                    </div>

                    <div class="alert alert-info border-0 rounded-3 d-flex align-items-start gap-2 small mb-0">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                        <div>
                            <strong>Catatan format:</strong>
                            <ul class="mb-0 ps-3">
                                <li><strong>Excel:</strong> kolom Kode, Uraian, Jumlah, Jenis (pendapatan/belanja/pembiayaan), Level (1-3), Keterangan.</li>
                                <li><strong>Word:</strong> satu tabel dengan kolom Kode, Uraian, Jumlah.</li>
                                <li><strong>PDF:</strong> baris berformat <code>Kode&nbsp;&nbsp;Uraian&nbsp;&nbsp;Jumlah</code>.</li>
                            </ul>
                            <span class="d-block mt-1">Untuk hasil terbaik, unduh template Excel atau Word di atas lalu isi datanya.</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-upload me-1"></i> Impor Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Hapus SELURUH Data APBDes per Tahun --}}
<div class="modal fade" id="modalHapusTahun" tabindex="-1" aria-labelledby="modalHapusTahunLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('admin.apbdes.destroyTahun') }}" method="POST" id="formHapusTahun">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger" id="modalHapusTahunLabel">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Hapus Data per Tahun
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <p class="text-muted small mb-3">
                        Aksi ini akan menghapus <strong>seluruh baris data APBDes</strong> pada tahun yang dipilih,
                        beserta seluruh RAB dan dokumentasi realisasi yang menempel padanya. Tindakan ini
                        <strong class="text-danger">tidak dapat dibatalkan</strong>.
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Data tahun berapa yang akan dihapus?</label>
                        <select name="tahun_pilih" id="pilihTahunHapus" class="form-select" required
                                onchange="document.getElementById('labelTahunKonfirmasi').innerText = this.value;
                                          document.getElementById('konfirmasiTahunInput').value = '';
                                          document.getElementById('btnKonfirmasiHapusTahun').disabled = true;">
                            <option value="" selected disabled>-- Pilih Tahun Anggaran --</option>
                            @foreach($tahunTersedia as $t)
                                <option value="{{ $t }}">Tahun {{ $t }} ({{ \App\Models\Apbdes::where('tahun_anggaran', $t)->count() }} baris data)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold">
                            Ketik <span class="text-danger fw-bold" id="labelTahunKonfirmasi">tahun</span> untuk konfirmasi
                        </label>
                        <input type="text" name="konfirmasi_tahun" id="konfirmasiTahunInput" class="form-control"
                               placeholder="Ketik ulang tahun di atas" autocomplete="off"
                               oninput="document.getElementById('btnKonfirmasiHapusTahun').disabled =
                                        (this.value !== document.getElementById('pilihTahunHapus').value);">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnKonfirmasiHapusTahun" class="btn btn-danger rounded-pill px-4" disabled>
                        <i class="bi bi-trash3 me-1"></i> Hapus Seluruh Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .upload-drag-area {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        background-color: #f8fafc;
        padding: 32px 20px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .upload-drag-area:hover,
    .upload-drag-area.dragover {
        border-color: #0f7a45;
        background-color: #f0fdf4;
    }
    .file-icon-box {
        font-size: 2.2rem;
        margin-bottom: 10px;
    }
</style>
@endpush

@push('scripts')
<script>
    function previewFileIndex(input) {
        const previewBtn = document.getElementById('fileNamePreviewIndex');
        if (input.files && input.files[0]) {
            previewBtn.innerText = "Terpilih: " + input.files[0].name;
            previewBtn.classList.remove('btn-outline-success');
            previewBtn.classList.add('btn-success');
        }
    }

    (function () {
        const dropArea = document.getElementById('dropAreaIndex');
        const fileInput = document.getElementById('fileInputIndex');
        if (!dropArea || !fileInput) return;

        ['dragenter', 'dragover'].forEach(evt => {
            dropArea.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropArea.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            dropArea.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropArea.classList.remove('dragover');
            });
        });

        dropArea.addEventListener('drop', (e) => {
            const files = e.dataTransfer.files;
            if (files && files.length) {
                fileInput.files = files;
                previewFileIndex(fileInput);
            }
        });
    })();

    @if($errors->any() || session('error'))
        document.addEventListener('DOMContentLoaded', function () {
            const targetId = @json(session('error_modal', 'modalImportApbdes'));
            const modalEl = document.getElementById(targetId);
            if (modalEl && window.bootstrap) {
                new bootstrap.Modal(modalEl).show();
            }
        });
    @endif
</script>
@endpush