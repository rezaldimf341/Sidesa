@extends('layouts.app')
@section('title','Profil Desa')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Profil {{ $profil->nama_desa }}</h2>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card card-info p-4 mb-4">
                <h5>Sejarah Desa</h5>
                <p style="white-space:pre-line">{{ $profil->sejarah ?? 'Belum ada data.' }}</p>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card card-info p-4 h-100">
                        <h5>Visi</h5>
                        <p style="white-space:pre-line">{{ $profil->visi ?? '-' }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-info p-4 h-100">
                        <h5>Misi</h5>
                        <p style="white-space:pre-line">{{ $profil->misi ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-info p-4">
                <h6>Data Umum</h6>
                <table class="table table-sm">
                    <tr><td>Kepala Desa</td><td>: {{ $profil->kepala_desa }}</td></tr>
                    <tr><td>Kecamatan</td><td>: {{ $profil->kecamatan }}</td></tr>
                    <tr><td>Kabupaten</td><td>: {{ $profil->kabupaten }}</td></tr>
                    <tr><td>Provinsi</td><td>: {{ $profil->provinsi }}</td></tr>
                    <tr><td>Luas Wilayah</td><td>: {{ $profil->luas_wilayah ?? '-' }}</td></tr>
                    <tr><td>Jumlah Penduduk</td><td>: {{ $profil->jumlah_penduduk ?? '-' }}</td></tr>
                    <tr><td>Alamat Kantor</td><td>: {{ $profil->alamat_kantor }}</td></tr>
                    <tr><td>No. Telp</td><td>: {{ $profil->no_telp ?? '-' }}</td></tr>
                    <tr><td>Email</td><td>: {{ $profil->email ?? '-' }}</td></tr>
                </table>
                <h6 class="mt-3">Batas Wilayah</h6>
                <table class="table table-sm">
                    <tr><td>Utara</td><td>: {{ $profil->batas_utara ?? '-' }}</td></tr>
                    <tr><td>Selatan</td><td>: {{ $profil->batas_selatan ?? '-' }}</td></tr>
                    <tr><td>Timur</td><td>: {{ $profil->batas_timur ?? '-' }}</td></tr>
                    <tr><td>Barat</td><td>: {{ $profil->batas_barat ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
