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
@endsection
