@extends('layouts.admin')
@section('title','Tulis Artikel Baru')

@section('content')
<div class="card card-stat p-4">
    <form method="POST" action="{{ route('admin.artikel.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" placeholder="Berita/Pengumuman/Kegiatan" value="{{ old('kategori') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Publish</label>
                <input type="date" name="tanggal_publish" class="form-control" value="{{ old('tanggal_publish', date('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="draft">Draft</option>
                    <option value="published">Publish</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Gambar Sampul</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            {{-- === FITUR BARU: Upload beberapa foto === --}}
            <div class="col-12">
                <label class="form-label">Foto Tambahan (Galeri)</label>
                <input type="file" name="gambar_tambahan[]" id="gambar_tambahan" class="form-control" accept="image/*" multiple>
                <small class="text-muted">Bisa pilih lebih dari satu foto (tahan Ctrl/Cmd saat memilih).</small>

                {{-- Preview foto yang dipilih --}}
                <div id="preview-galeri" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>
            {{-- === END FITUR BARU === --}}

            <div class="col-12">
                <label class="form-label">Konten</label>
                <textarea name="konten" class="form-control" rows="10" required>{{ old('konten') }}</textarea>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-success">Publikasikan</button>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.getElementById('gambar_tambahan').addEventListener('change', function (e) {
    const preview = document.getElementById('preview-galeri');
    preview.innerHTML = '';
    Array.from(e.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function (ev) {
            const img = document.createElement('img');
            img.src = ev.target.result;
            img.style.width = '100px';
            img.style.height = '100px';
            img.style.objectFit = 'cover';
            img.className = 'rounded border';
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endpush
@endsection