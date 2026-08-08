@extends('layouts.app')
@section('title','Transparansi APBDes')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">Transparansi APBDes Tahun {{ $tahun }}</h2>
        <form method="GET" class="d-flex">
            <select name="tahun" class="form-select" onchange="this.form.submit()">
                @foreach($tahunTersedia as $t)
                    <option value="{{ $t }}" {{ (string)$tahun === (string)$t ? 'selected':'' }}>Tahun {{ $t }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-info p-3 text-center">
                <span class="text-muted small">Total Pendapatan</span>
                <h4 class="text-success">Rp {{ number_format($pendapatanTotal,0,',','.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-info p-3 text-center">
                <span class="text-muted small">Total Belanja</span>
                <h4 class="text-danger">Rp {{ number_format($belanjaTotal,0,',','.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-info p-3 text-center">
                <span class="text-muted small">SiLPA / Pembiayaan</span>
                <h4 class="text-primary">Rp {{ number_format($pembiayaanTotal,0,',','.') }}</h4>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-5">
            <div class="card card-info p-3">
                <h6 class="mb-3">Sumber Pendapatan Desa</h6>
                <canvas id="chartPendapatan" height="230"></canvas>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card card-info p-3">
                <h6 class="mb-3">Belanja Desa per Bidang</h6>
                <canvas id="chartBelanja" height="230"></canvas>
            </div>
        </div>
    </div>

    <div class="card card-info p-3">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="mb-0">Rincian Lengkap APBDes {{ $tahun }}</h5>
            <span class="small text-muted">
                <i class="bi bi-info-circle me-1"></i>Klik ikon <i class="bi bi-eye"></i> untuk melihat RAB &amp; dokumentasi realisasi
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode</th><th>Uraian</th><th class="text-end">Jumlah (Rp)</th><th>Keterangan</th><th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($strukturLengkap as $kategori)
                    <tr class="table-success fw-bold">
                        <td>{{ $kategori->kode }}</td><td>{{ $kategori->uraian }}</td>
                        <td class="text-end">{{ number_format($kategori->jumlah,0,',','.') }}</td>
                        <td>{{ $kategori->keterangan }}</td>
                        <td></td>
                    </tr>
                    @foreach($kategori->children as $bidang)
                        <tr class="table-light fw-semibold">
                            <td>{{ $bidang->kode }}</td><td class="ps-3">{{ $bidang->uraian }}</td>
                            <td class="text-end">{{ number_format($bidang->jumlah,0,',','.') }}</td>
                            <td>{{ $bidang->keterangan }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalItem{{ $bidang->id }}" title="Lihat RAB & Dokumentasi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                        @foreach($bidang->children as $rincian)
                            <tr>
                                <td>{{ $rincian->kode }}</td><td class="ps-4">{{ $rincian->uraian }}</td>
                                <td class="text-end">{{ number_format($rincian->jumlah,0,',','.') }}</td>
                                <td>{{ $rincian->keterangan }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalItem{{ $rincian->id }}" title="Lihat RAB & Dokumentasi">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ===== Semua modal detail (RAB + Dokumentasi) per item, dirender sekali di luar tabel ===== --}}
@foreach($strukturLengkap as $kategori)
    @foreach($kategori->children as $bidang)
        @include('partials._modal_detail_apbdes', ['item' => $bidang])
        @foreach($bidang->children as $rincian)
            @include('partials._modal_detail_apbdes', ['item' => $rincian])
        @endforeach
    @endforeach
@endforeach

@endsection

@section('scripts')
<script>
const rupiah = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');

new Chart(document.getElementById('chartPendapatan'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($rincianPendapatan->pluck('uraian')) !!},
        datasets: [{ data: {!! json_encode($rincianPendapatan->pluck('jumlah')) !!}, backgroundColor: ['#0f7a45','#2c5c43','#8bc34a','#c8e6c9'] }]
    },
    options: { plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (c) => c.label + ': ' + rupiah(c.raw) } } } }
});

new Chart(document.getElementById('chartBelanja'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($rincianBelanja->pluck('uraian')->map(fn($u)=>\Illuminate\Support\Str::limit($u,25))) !!},
        datasets: [{ label: 'Realisasi Belanja (Rp)', data: {!! json_encode($rincianBelanja->pluck('jumlah')) !!}, backgroundColor: '#1b3a2b' }]
    },
    options: {
        indexAxis: 'y',
        plugins: { legend: { display:false }, tooltip: { callbacks: { label: (c) => rupiah(c.raw) } } },
        scales: { x: { ticks: { callback: (v)=>rupiah(v) } } }
    }
});
</script>
@endsection