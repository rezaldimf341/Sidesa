@extends('layouts.admin')
@section('title', 'Dashboard Transparansi APBD')

@push('styles')
<!-- Bootstrap Icons CDN (jika belum dimasukkan di layout utama) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0f7a45 0%, #13a25b 100%);
        --danger-gradient: linear-gradient(135deg, #d32f2f 0%, #f44336 100%);
        --info-gradient: linear-gradient(135deg, #0288d1 0%, #03a9f4 100%);
        --warning-gradient: linear-gradient(135deg, #f57c00 0%, #ff9800 100%);
    }

    /* Top Header & Cards Styling */
    .top-header-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: none;
    }

    .stat-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        background: #ffffff;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    /* Icon Box Shape */
    .icon-shape {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    /* Soft Subtitle Colors */
    .bg-gradient-success-subtle { background: rgba(15, 122, 69, 0.1); color: #0f7a45; }
    .bg-gradient-danger-subtle { background: rgba(211, 47, 47, 0.1); color: #d32f2f; }
    .bg-gradient-info-subtle { background: rgba(2, 136, 209, 0.1); color: #0288d1; }
    .bg-gradient-warning-subtle { background: rgba(245, 124, 0, 0.1); color: #f57c00; }

    /* Header Profile & Notification Elements */
    .avatar-circle {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, #0f7a45, #13a25b);
        color: white;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .btn-header-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        color: #495057;
        transition: all 0.2s ease;
    }

    .btn-header-icon:hover {
        background-color: #e9ecef;
        color: #0f7a45;
    }

    .notification-dropdown {
        width: 320px;
        border-radius: 14px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .profile-dropdown {
        width: 220px;
        border-radius: 14px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .chart-container {
        position: relative;
        min-height: 280px;
    }

    .card-header-clean {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding-bottom: 1rem;
    }
</style>
@endpush

@section('content')
<!-- ==================== HEADER BAR MODERN ==================== -->
<div class="card top-header-card p-3 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        
        <!-- Judul Dashboard & Subtitle -->
        <div>
            <span class="text-uppercase tracking-wider text-muted fw-bold small">Dashboard APBD</span>
            <h4 class="fw-bold mb-0 text-dark">Ringkasan Eksekutif</h4>
            <p class="text-muted small mb-0">Pemantauan realisasi keuangan dan aktivitas dokumen desa.</p>
        </div>

        <!-- Aksi Kanan: Filter Tahun, Pemberitahuan & Profile User -->
        <div class="d-flex align-items-center gap-2 gap-md-3 flex-wrap">
            
            <!-- Filter Tahun Anggaran -->
            <div class="card border px-3 py-1 bg-light rounded-pill shadow-none mb-0">
                <form method="GET" class="d-flex align-items-center gap-2 mb-0">
                    <i class="bi bi-calendar-event text-success"></i>
                    <select name="tahun" class="form-select form-select-sm border-0 bg-transparent fw-bold text-success shadow-none cursor-pointer py-1" onchange="this.form.submit()">
                        @foreach($tahunTersedia as $t)
                            <option value="{{ $t }}" {{ (string)$tahun === (string)$t ? 'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="vr opacity-25 d-none d-sm-block" style="height: 28px;"></div>

            <!-- Dropdown Pemberitahuan / Notifikasi -->
            <div class="dropdown">
                <button class="btn btn-header-icon position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5"></i>
                    <!-- Indicator Bintik Merah -->
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">Notifikasi Baru</span>
                    </span>
                </button>
                
                <div class="dropdown-menu dropdown-menu-end notification-dropdown p-2 mt-2">
                    <div class="d-flex align-items-center justify-content-between px-2 py-1 mb-2 border-bottom">
                        <h6 class="fw-bold mb-0">Pemberitahuan</h6>
                        <span class="badge bg-success-subtle text-success rounded-pill small">2 Baru</span>
                    </div>
                    
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action border-0 rounded p-2 mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-success-subtle text-success p-2 rounded-circle">
                                    <i class="bi bi-file-earmark-check"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0 small fw-semibold text-dark">Laporan APBD {{ $tahun }} diperbarui</p>
                                    <small class="text-muted" style="font-size: 0.75rem;">10 menit lalu</small>
                                </div>
                            </div>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action border-0 rounded p-2 mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-warning-subtle text-warning p-2 rounded-circle">
                                    <i class="bi bi-journal-plus"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0 small fw-semibold text-dark">Dokumentasi baru ditambahkan</p>
                                    <small class="text-muted" style="font-size: 0.75rem;">1 jam lalu</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="text-center pt-2 border-top mt-1">
                        <a href="#" class="text-success small fw-semibold text-decoration-none">Lihat Semua Notifikasi</a>
                    </div>
                </div>
            </div>

            <!-- Dropdown Profile User -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle p-1" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-circle shadow-sm">
                        {{-- Mengambil inisial nama atau default 'A' --}}
                        {{ strtoupper(substr(Auth::user()->name ?? 'Admin Desa', 0, 2)) }}
                    </div>
                    <div class="d-none d-lg-block text-start me-1">
                        <h6 class="mb-0 text-dark fw-bold small">{{ Auth::user()->name ?? 'Admin Desa Pattirolokka' }}</h6>
                        <span class="text-muted d-block" style="font-size: 0.75rem;">Administrator</span>
                    </div>
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end profile-dropdown p-2 mt-2">
                    <li class="px-2 py-2 border-bottom mb-1 d-lg-none">
                        <h6 class="mb-0 text-dark fw-bold small">{{ Auth::user()->name ?? 'Admin Desa' }}</h6>
                        <span class="text-muted small">Administrator</span>
                    </li>
                    <li>
                        <a class="dropdown-item rounded py-2 d-flex align-items-center gap-2 text-secondary" href="#">
                            <i class="bi bi-person"></i> Profil Saya
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded py-2 d-flex align-items-center gap-2 text-secondary" href="#">
                            <i class="bi bi-gear"></i> Pengaturan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item rounded py-2 d-flex align-items-center gap-2 text-danger w-100 border-0 bg-transparent">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>

<!-- ==================== KARTU RINGKASAN RINGKASAN ==================== -->
<div class="row g-3 mb-4">
    <!-- Total Pendapatan -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Total Pendapatan</span>
                <div class="icon-shape bg-gradient-success-subtle">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
            <h4 class="fw-bold text-dark mb-1">Rp {{ number_format($pendapatanTotal,0,',','.') }}</h4>
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small">
                <i class="bi bi-arrow-up-right me-1"></i>Anggaran {{ $tahun }}
            </span>
        </div>
    </div>

    <!-- Total Belanja -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Total Belanja</span>
                <div class="icon-shape bg-gradient-danger-subtle">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
            <h4 class="fw-bold text-dark mb-1">Rp {{ number_format($belanjaTotal,0,',','.') }}</h4>
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill small">
                <i class="bi bi-arrow-down-right me-1"></i>Realisasi
            </span>
        </div>
    </div>

    <!-- SiLPA / Pembiayaan -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">SiLPA / Pembiayaan</span>
                <div class="icon-shape bg-gradient-info-subtle">
                    <i class="bi bi-piggy-bank"></i>
                </div>
            </div>
            <h4 class="fw-bold text-dark mb-1">Rp {{ number_format($pembiayaanTotal,0,',','.') }}</h4>
            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill small">
                Sisa Anggaran
            </span>
        </div>
    </div>

    <!-- Artikel & Dokumentasi -->
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Artikel / Dokumentasi</span>
                <div class="icon-shape bg-gradient-warning-subtle">
                    <i class="bi bi-journal-text"></i>
                </div>
            </div>
            <h4 class="fw-bold text-dark mb-1">
                {{ $totalArtikel }} <span class="fs-6 text-muted fw-normal">artikel</span> 
                <span class="text-muted fs-5 mx-1">&middot;</span> 
                {{ $totalDokumentasi }} <span class="fs-6 text-muted fw-normal">dok.</span>
            </h4>
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill small">
                Terpublikasi
            </span>
        </div>
    </div>
</div>

<!-- ==================== VISUALISASI CHART (GRAFIK) ==================== -->
<div class="row g-3 mb-4">
    <!-- Doughnut Chart Pendapatan -->
    <div class="col-lg-5">
        <div class="card stat-card p-3 h-100">
            <div class="card-header-clean d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">Rincian Pendapatan Desa</h6>
                <i class="bi bi-pie-chart text-muted"></i>
            </div>
            <div class="card-body p-0 pt-3 chart-container d-flex align-items-center justify-content-center">
                <canvas id="chartPendapatan"></canvas>
            </div>
        </div>
    </div>

    <!-- Bar Chart Belanja -->
    <div class="col-lg-7">
        <div class="card stat-card p-3 h-100">
            <div class="card-header-clean d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">Belanja Desa per Bidang</h6>
                <i class="bi bi-bar-chart-line text-muted"></i>
            </div>
            <div class="card-body p-0 pt-3 chart-container">
                <canvas id="chartBelanja"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Line Chart Tren -->
<div class="row g-3">
    <div class="col-12">
        <div class="card stat-card p-3">
            <div class="card-header-clean d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">Tren Pendapatan vs Belanja Antar Tahun</h6>
                <i class="bi bi-graph-up-arrow text-muted"></i>
            </div>
            <div class="card-body p-0 pt-3" style="min-height: 240px;">
                <canvas id="chartTren" height="80"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const rupiah = (v) => 'Rp ' + Number(v).toLocaleString('id-ID');

// Chart Global Styling
Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', sans-serif";
Chart.defaults.color = '#6c757d';

// Chart Pendapatan (Doughnut)
new Chart(document.getElementById('chartPendapatan'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($rincianPendapatan->pluck('uraian')) !!},
        datasets: [{
            data: {!! json_encode($rincianPendapatan->pluck('jumlah')) !!},
            backgroundColor: ['#0f7a45', '#13a25b', '#4caf50', '#81c784', '#c8e6c9'],
            borderWidth: 2,
            borderColor: '#ffffff',
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { 
                position: 'bottom',
                labels: { boxWidth: 12, usePointStyle: true, padding: 15 }
            },
            tooltip: { 
                callbacks: { label: (c) => ' ' + c.label + ': ' + rupiah(c.raw) } 
            }
        },
        cutout: '70%'
    }
});

// Chart Belanja (Horizontal Bar)
new Chart(document.getElementById('chartBelanja'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($rincianBelanja->pluck('uraian')->map(fn($u)=>\Illuminate\Support\Str::limit($u, 22))) !!},
        datasets: [{
            label: 'Realisasi Belanja',
            data: {!! json_encode($rincianBelanja->pluck('jumlah')) !!},
            backgroundColor: '#1b3a2b',
            borderRadius: 6,
            barThickness: 18
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (c) => ' Total: ' + rupiah(c.raw) } }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { callback: (v) => 'Rp ' + (v / 1000000).toFixed(0) + ' Jt' }
            },
            y: {
                grid: { display: false }
            }
        }
    }
});

// Chart Tren (Area Line Chart)
new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: {
        labels: {!! json_encode($trenLabels) !!},
        datasets: [
            { 
                label: 'Pendapatan', 
                data: {!! json_encode($trenPendapatan) !!}, 
                borderColor: '#0f7a45', 
                backgroundColor: 'rgba(15, 122, 69, 0.08)', 
                fill: true, 
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#0f7a45'
            },
            { 
                label: 'Belanja', 
                data: {!! json_encode($trenBelanja) !!}, 
                borderColor: '#d32f2f', 
                backgroundColor: 'rgba(211, 47, 47, 0.08)', 
                fill: true, 
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#d32f2f'
            },
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                align: 'end',
                labels: { usePointStyle: true, boxWidth: 8 }
            },
            tooltip: { 
                callbacks: { label: (c) => ' ' + c.dataset.label + ': ' + rupiah(c.raw) } 
            }
        },
        scales: {
            y: {
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: { callback: (v) => 'Rp ' + (v / 1000000).toFixed(0) + ' Jt' }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});
</script>
@endsection