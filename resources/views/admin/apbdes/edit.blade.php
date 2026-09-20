@extends('layouts.admin')
@section('title','Edit Data APBDes')

@section('content')
<div class="card card-stat p-4">
    <form method="POST" action="{{ route('admin.apbdes.update',$item->id) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tahun Anggaran</label>
                <input type="number" name="tahun_anggaran" class="form-control" value="{{ old('tahun_anggaran',$item->tahun_anggaran) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kode</label>
                <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode',$item->kode) }}" required>
                @error('kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Uraian</label>
                <input type="text" name="uraian" class="form-control" value="{{ old('uraian',$item->uraian) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jumlah (Rp)</label>
                <input type="number" step="1" min="0" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', (int) $item->jumlah) }}" required>
                @error('jumlah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis</label>
                <select name="jenis" class="form-select" required>
                    @foreach(['pendapatan','belanja','pembiayaan'] as $j)
                        <option value="{{ $j }}" {{ old('jenis',$item->jenis)==$j?'selected':'' }}>{{ ucfirst($j) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Level</label>
                <select name="level" class="form-select" required>
                    <option value="1" {{ old('level',$item->level)=='1'?'selected':'' }}>1 - Kategori Utama</option>
                    <option value="2" {{ old('level',$item->level)=='2'?'selected':'' }}>2 - Bidang / Sub Kategori</option>
                    <option value="3" {{ old('level',$item->level)=='3'?'selected':'' }}>3 - Rincian Kegiatan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Induk Data (Parent)</label>
                <select name="parent_id" class="form-select">
                    <option value="">-- Tidak ada (kategori utama) --</option>
                    @foreach($induk as $i)
                        <option value="{{ $i->id }}" {{ old('parent_id',$item->parent_id)==$i->id?'selected':'' }}>{{ $i->kode }} - {{ $i->uraian }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan',$item->keterangan) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control" value="{{ old('urutan',$item->urutan) }}">
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('admin.apbdes.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection