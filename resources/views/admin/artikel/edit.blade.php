@extends('layouts.admin')
@section('title','Edit Artikel')

@section('content')
<div class="card card-stat p-4">
    <form method="POST" action="{{ route('admin.artikel.update',$artikel->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul',$artikel->judul) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="{{ old('kategori',$artikel->kategori) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Publish</label>
                <input type="date" name="tanggal_publish" class="form-control" value="{{ old('tanggal_publish', optional($artikel->tanggal_publish)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="draft" {{ $artikel->status=='draft'?'selected':'' }}>Draft</option>
                    <option value="published" {{ $artikel->status=='published'?'selected':'' }}>Publish</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Gambar Sampul</label>
                @if($artikel->gambar)
                    <div class="mb-2"><img src="{{ asset('storage/'.$artikel->gambar) }}" style="height:60px" class="rounded"></div>
                @endif
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            {{-- === FITUR BARU: Galeri Foto Tambahan === --}}
            <div class="col-12">
                <label class="form-label">Foto Tambahan (Galeri)</label>
                <input type="file" name="gambar_tambahan[]" id="gambar_tambahan" class="form-control" accept="image/*" multiple>
                <small class="text-muted">Pilih satu atau beberapa foto baru untuk ditambahkan ke galeri. Foto lama tidak akan terhapus.</small>
                <div id="preview-galeri" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>

            @if($artikel->gambarTambahan->count())
                <div class="col-12">
                    <label class="form-label">Foto Galeri Saat Ini</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($artikel->gambarTambahan as $foto)
                            <div class="position-relative">
                                <img src="{{ asset('storage/'.$foto->path) }}" style="width:100px;height:100px;object-fit:cover;" class="rounded border">
                                <form action="{{ route('admin.artikel.gambar.destroy', $foto->id) }}" method="POST"
                                      class="position-absolute top-0 end-0 m-1"
                                      onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger py-0 px-2">&times;</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            {{-- === END FITUR BARU === --}}

            <div class="col-12">
                <label class="form-label">Konten</label>
                <textarea name="konten" class="form-control" rows="10" required>{{ old('konten',$artikel->konten) }}</textarea>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-success">Simpan Perubahan</button>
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