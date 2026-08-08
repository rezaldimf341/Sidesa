@extends('layouts.admin')
@section('title','Dokumentasi Realisasi APBDes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" class="d-flex gap-2 flex-wrap">
        <select name="tahun" class="form-select" style="width: 180px;" onchange="this.form.submit()">
            <option value="">Semua Tahun</option>
            @foreach($tahunTersedia as $t)
                <option value="{{ $t }}" {{ (string)$tahun === (string)$t ? 'selected':'' }}>
                    Tahun {{ $t }}
                </option>
            @endforeach
        </select>

        <select name="belanja" class="form-select" style="width: 260px;" onchange="this.form.submit()">
            <option value="">Semua Belanja</option>
            @foreach($items as $i)
                <option value="{{ $i->id }}" {{ (string)$belanja === (string)$i->id ? 'selected':'' }}>
                    {{ $i->kode }} - {{ $i->uraian }}
                </option>
            @endforeach
        </select>
    </form>

    <a href="{{ route('admin.dokumentasi.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Tambah Dokumentasi
    </a>
</div>

<div class="card card-stat">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;">#</th>
                    <th style="width:90px;">Preview</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Item Belanja (APBDes)</th>
                    <th>Deskripsi</th>
                    <th style="width:90px;" class="text-center">File</th>
                    <th style="width:190px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumentasi as $d)
                    @php
                        $firstFile = $d->all_files->first();
                        $totalFiles = $d->all_files->count();
                        $isMerged = $d->merged_ids->count() > 1;
                        $firstExt = $firstFile ? strtolower(pathinfo($firstFile->file, PATHINFO_EXTENSION)) : null;
                        $firstIsImg = in_array($firstExt, ['jpg','jpeg','png']);
                        $firstIsPdf = $firstExt === 'pdf';
                        $firstIsWord = in_array($firstExt, ['doc','docx']);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration + ($dokumentasi->currentPage() - 1) * $dokumentasi->perPage() }}</td>

                        <td>
                            @if($totalFiles > 0)
                                <a href="#" role="button" data-bs-toggle="modal" data-bs-target="#modalFile{{ $d->id }}" title="Lihat file">
                                    @if($firstIsImg)
                                        <img src="{{ asset('storage/'.$firstFile->file) }}"
                                             style="width:56px;height:56px;object-fit:cover;border-radius:6px;">
                                    @elseif($firstIsPdf)
                                        <i class="bi bi-file-earmark-pdf text-danger" style="font-size:1.6rem;"></i>
                                    @elseif($firstIsWord)
                                        <i class="bi bi-file-earmark-word text-primary" style="font-size:1.6rem;"></i>
                                    @else
                                        <i class="bi bi-file-earmark text-secondary" style="font-size:1.6rem;"></i>
                                    @endif
                                </a>
                            @else
                                <i class="bi bi-image text-muted" style="font-size:1.6rem;"></i>
                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $d->judul }}
                            @if($isMerged)
                                <span class="badge bg-info-subtle text-info-emphasis ms-1" title="{{ $d->merged_ids->count() }} data digabung karena judul sama">
                                    <i class="bi bi-link-45deg"></i> {{ $d->merged_ids->count() }} data
                                </span>
                            @endif
                        </td>

                        <td>
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ optional($d->tanggal)->format('d M Y') ?? 'Tanpa tanggal' }}
                        </td>

                        <td>
                            @if($d->apbdes)
                                <span class="badge bg-primary-subtle text-primary-emphasis">
                                    {{ $d->apbdes->kode }} - {{ $d->apbdes->uraian }}
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary-emphasis">Umum</span>
                            @endif
                        </td>

                        <td class="text-muted small">
                            {{ \Illuminate\Support\Str::limit($d->deskripsi, 60) }}
                        </td>

                        <td class="text-center">
                            @if($totalFiles > 0)
                                <a href="#" role="button" class="badge bg-dark text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalFile{{ $d->id }}">
                                    <i class="bi bi-images me-1"></i>{{ $totalFiles }}
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('admin.dokumentasi.create', $d->id) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.dokumentasi.destroy', $d->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus dokumentasi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                                @if($isMerged)
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Data lain dengan judul sama">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @foreach($d->merged_ids as $mid)
                                                @if($mid != $d->id)
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.dokumentasi.create', $mid) }}">
                                                            <i class="bi bi-pencil me-1"></i> Edit data #{{ $mid }}
                                                        </a>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @if($totalFiles > 0)
                        <div class="modal fade" id="modalFile{{ $d->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ $d->judul }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            @foreach($d->all_files as $file)
                                                @php
                                                    $ext = strtolower(pathinfo($file->file, PATHINFO_EXTENSION));
                                                    $isImg = in_array($ext, ['jpg','jpeg','png']);
                                                    $isPdf = $ext === 'pdf';
                                                    $isWord = in_array($ext, ['doc','docx']);
                                                @endphp
                                                <div class="col-6 col-md-4">
                                                    @if($isImg)
                                                        <a href="{{ asset('storage/'.$file->file) }}" target="_blank">
                                                            <img src="{{ asset('storage/'.$file->file) }}"
                                                                 class="img-fluid rounded"
                                                                 style="height:110px;width:100%;object-fit:cover;">
                                                        </a>
                                                    @elseif($isPdf)
                                                        <a href="{{ asset('storage/'.$file->file) }}" target="_blank"
                                                           class="d-block text-center p-3 border rounded text-decoration-none">
                                                            <i class="bi bi-file-earmark-pdf display-6 text-danger d-block mb-1"></i>
                                                            <span class="small text-dark">Buka PDF</span>
                                                        </a>
                                                    @elseif($isWord)
                                                        <a href="{{ asset('storage/'.$file->file) }}" target="_blank"
                                                           class="d-block text-center p-3 border rounded text-decoration-none">
                                                            <i class="bi bi-file-earmark-word display-6 text-primary d-block mb-1"></i>
                                                            <span class="small text-dark">Buka Word</span>
                                                        </a>
                                                    @else
                                                        <a href="{{ asset('storage/'.$file->file) }}" target="_blank"
                                                           class="d-block text-center p-3 border rounded text-decoration-none">
                                                            <i class="bi bi-file-earmark display-6 text-secondary d-block mb-1"></i>
                                                            <span class="small text-dark">Buka File</span>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="alert alert-info text-center mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                Belum ada dokumentasi{{ $tahun ? ' untuk tahun ' . $tahun : '' }}{{ $belanja ? ' pada belanja yang dipilih' : '' }}.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $dokumentasi->links() }}
</div>
@endsection