@extends('layouts.admin')
@section('title','Profil Desa')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold">Profil Desa</h4>
        <p class="text-muted mb-0">Kelola informasi umum, wilayah, dan data kepala desa yang tampil di website.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data" id="formProfil">
    @csrf @method('PUT')

    {{-- ============ INFORMASI UMUM ============ --}}
    <div class="card card-stat mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="section-icon me-3"><i class="bi bi-signpost-2"></i></div>
                <div>
                    <h5 class="mb-0 fw-semibold">Informasi Umum</h5>
                    <small class="text-muted">Identitas dan kontak resmi desa</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nama Desa</label>
                    <input type="text" name="nama_desa" class="form-control @error('nama_desa') is-invalid @enderror"
                           value="{{ old('nama_desa',$profil->nama_desa) }}" required>
                    @error('nama_desa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan',$profil->kecamatan) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kabupaten</label>
                    <input type="text" name="kabupaten" class="form-control" value="{{ old('kabupaten',$profil->kabupaten) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Provinsi</label>
                    <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi',$profil->provinsi) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tahun Berdiri</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                        <input type="number" name="tahun_berdiri" class="form-control @error('tahun_berdiri') is-invalid @enderror"
                               min="1800" max="{{ date('Y') }}" placeholder="cth: 1965"
                               value="{{ old('tahun_berdiri',$profil->tahun_berdiri) }}">
                        @error('tahun_berdiri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">No. Telepon</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp',$profil->no_telp) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email',$profil->email) }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat Kantor Desa</label>
                    <input type="text" name="alamat_kantor" class="form-control" value="{{ old('alamat_kantor',$profil->alamat_kantor) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- ============ DATA WILAYAH ============ --}}
    <div class="card card-stat mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="section-icon me-3"><i class="bi bi-map"></i></div>
                <div>
                    <h5 class="mb-0 fw-semibold">Data Wilayah</h5>
                    <small class="text-muted">Batas wilayah, luas, dan jumlah penduduk</small>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12">
                    <label class="form-label">Dusun</label>
                    <textarea name="dusun" class="form-control" rows="2"
                              placeholder="Pisahkan tiap dusun dengan koma, cth: Dusun I, Dusun II, Dusun III">{{ old('dusun',$profil->dusun) }}</textarea>
                    <small class="text-muted">Daftar nama dusun/wilayah yang ada di desa ini.</small>
                </div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-arrow-up-short"></i> Batas Utara</label>
                    <input type="text" name="batas_utara" class="form-control" value="{{ old('batas_utara',$profil->batas_utara) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-arrow-down-short"></i> Batas Selatan</label>
                    <input type="text" name="batas_selatan" class="form-control" value="{{ old('batas_selatan',$profil->batas_selatan) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-arrow-right-short"></i> Batas Timur</label>
                    <input type="text" name="batas_timur" class="form-control" value="{{ old('batas_timur',$profil->batas_timur) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-arrow-left-short"></i> Batas Barat</label>
                    <input type="text" name="batas_barat" class="form-control" value="{{ old('batas_barat',$profil->batas_barat) }}">
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Luas Wilayah</label>
                    <input type="text" name="luas_wilayah" class="form-control" placeholder="cth: 12,5 km²" value="{{ old('luas_wilayah',$profil->luas_wilayah) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah Penduduk</label>
                    <div class="input-group">
                        <input type="number" name="jumlah_penduduk" class="form-control" value="{{ old('jumlah_penduduk',$profil->jumlah_penduduk) }}">
                        <span class="input-group-text">jiwa</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ PETA DESA ============ --}}
    <div class="card card-stat mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="section-icon me-3"><i class="bi bi-geo-alt"></i></div>
                <div>
                    <h5 class="mb-0 fw-semibold">Peta Desa</h5>
                    <small class="text-muted">Titik lokasi desa dan (opsional) gambar peta wilayah</small>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-7">
                    <label class="form-label d-block">Klik pada peta untuk menandai lokasi kantor desa</label>
                    <div id="adminMap" class="admin-map"></div>
                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-info-circle me-1"></i>Geser marker atau klik titik baru di peta, koordinat di bawah akan terisi otomatis.
                    </small>
                </div>

                <div class="col-md-5">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Latitude</label>
                            <input type="text" id="inputLat" name="latitude" class="form-control @error('latitude') is-invalid @enderror"
                                   placeholder="cth: -5.147665" value="{{ old('latitude',$profil->latitude) }}">
                            @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude</label>
                            <input type="text" id="inputLng" name="longitude" class="form-control @error('longitude') is-invalid @enderror"
                                   placeholder="cth: 119.432732" value="{{ old('longitude',$profil->longitude) }}">
                            @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label d-block">Gambar Peta Wilayah <span class="text-muted fw-normal">(opsional)</span></label>
                            <div class="upload-box" data-preview-target="preview-peta">
                                <img id="preview-peta" src="{{ $profil->peta_wilayah ? asset('storage/'.$profil->peta_wilayah) : '' }}"
                                     class="upload-preview {{ $profil->peta_wilayah ? '' : 'd-none' }}" alt="Peta wilayah desa">
                                <div class="upload-placeholder {{ $profil->peta_wilayah ? 'd-none' : '' }}">
                                    <i class="bi bi-map"></i>
                                    <span>Belum ada peta</span>
                                </div>
                                <label class="upload-btn">
                                    <i class="bi bi-upload me-1"></i> Pilih File
                                    <input type="file" name="peta_wilayah" accept="image/*" hidden onchange="previewImage(this,'preview-peta')">
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2">Peta administratif/denah dusun, kalau desa punya file resminya.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ SEJARAH, VISI & MISI ============ --}}
    <div class="card card-stat mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="section-icon me-3"><i class="bi bi-journal-text"></i></div>
                <div>
                    <h5 class="mb-0 fw-semibold">Sejarah, Visi &amp; Misi</h5>
                    <small class="text-muted">Narasi yang tampil pada halaman profil desa</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Sejarah Desa</label>
                    <textarea name="sejarah" class="form-control" rows="4">{{ old('sejarah',$profil->sejarah) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Visi</label>
                    <textarea name="visi" class="form-control" rows="3">{{ old('visi',$profil->visi) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Misi</label>
                    <textarea name="misi" class="form-control" rows="3">{{ old('misi',$profil->misi) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ MEDIA / LOGO & FOTO ============ --}}
    <div class="card card-stat mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="section-icon me-3"><i class="bi bi-images"></i></div>
                <div>
                    <h5 class="mb-0 fw-semibold">Logo &amp; Foto</h5>
                    <small class="text-muted">Gambar identitas visual desa</small>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label d-block">Logo Desa</label>
                    <div class="upload-box" data-preview-target="preview-logo">
                        <img id="preview-logo" src="{{ $profil->logo ? asset('storage/'.$profil->logo) : '' }}"
                             class="upload-preview {{ $profil->logo ? '' : 'd-none' }}" alt="Logo desa">
                        <div class="upload-placeholder {{ $profil->logo ? 'd-none' : '' }}">
                            <i class="bi bi-image"></i>
                            <span>Belum ada logo</span>
                        </div>
                        <label class="upload-btn">
                            <i class="bi bi-upload me-1"></i> Pilih File
                            <input type="file" name="logo" accept="image/*" hidden onchange="previewImage(this,'preview-logo')">
                        </label>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label d-block">Foto Kantor Desa</label>
                    <div class="upload-box" data-preview-target="preview-kantor">
                        <img id="preview-kantor" src="{{ $profil->foto_kantor ? asset('storage/'.$profil->foto_kantor) : '' }}"
                             class="upload-preview {{ $profil->foto_kantor ? '' : 'd-none' }}" alt="Foto kantor desa">
                        <div class="upload-placeholder {{ $profil->foto_kantor ? 'd-none' : '' }}">
                            <i class="bi bi-building"></i>
                            <span>Belum ada foto</span>
                        </div>
                        <label class="upload-btn">
                            <i class="bi bi-upload me-1"></i> Pilih File
                            <input type="file" name="foto_kantor" accept="image/*" hidden onchange="previewImage(this,'preview-kantor')">
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ KEPALA DESA ============ --}}
    <div class="card card-stat mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
                <div class="section-icon me-3"><i class="bi bi-person-badge"></i></div>
                <div>
                    <h5 class="mb-0 fw-semibold">Kepala Desa</h5>
                    <small class="text-muted">Profil dan sambutan yang tampil di halaman Beranda</small>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-3">
                    <label class="form-label d-block">Foto Kepala Desa</label>
                    <div class="upload-box upload-box-round">
                        <img id="preview-kades" src="{{ $profil->foto_kepala_desa ? asset('storage/'.$profil->foto_kepala_desa) : '' }}"
                             class="upload-preview-round {{ $profil->foto_kepala_desa ? '' : 'd-none' }}" alt="Foto kepala desa">
                        <div class="upload-placeholder-round {{ $profil->foto_kepala_desa ? 'd-none' : '' }}">
                            <i class="bi bi-person"></i>
                        </div>
                        <label class="upload-btn upload-btn-sm">
                            <i class="bi bi-upload"></i>
                            <input type="file" name="foto_kepala_desa" accept="image/*" hidden onchange="previewImage(this,'preview-kades')">
                        </label>
                    </div>
                    <small class="text-muted d-block mt-2">Rasio 1:1 (persegi) agar pas dengan bingkai bulat di Beranda.</small>
                </div>

                <div class="col-md-9">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Kepala Desa</label>
                            <input type="text" name="kepala_desa" class="form-control" value="{{ old('kepala_desa',$profil->kepala_desa) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="jabatan_kepala_desa" class="form-control" placeholder="Kepala Desa" value="{{ old('jabatan_kepala_desa',$profil->jabatan_kepala_desa) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Sambutan Kepala Desa</label>
                            <textarea name="sambutan_kepala_desa" class="form-control" rows="4"
                                      placeholder="Kutipan singkat sambutan yang akan tampil di halaman Beranda">{{ old('sambutan_kepala_desa',$profil->sambutan_kepala_desa) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ ACTION BAR ============ --}}
    <div class="save-bar">
        <div class="text-muted small">
            <i class="bi bi-info-circle me-1"></i>Perubahan akan langsung tampil di website setelah disimpan.
        </div>
        <button type="submit" class="btn btn-success px-4">
            <i class="bi bi-check2-circle me-1"></i> Simpan Profil
        </button>
    </div>
</form>

<style>
    .section-icon{
        width:44px;height:44px;border-radius:12px;
        background:#e8f5ee;color:#198754;
        display:flex;align-items:center;justify-content:center;
        font-size:1.2rem;flex-shrink:0;
    }
    .upload-box{
        border:1px dashed #d0d5dd;border-radius:12px;
        padding:1rem;display:flex;align-items:center;gap:1rem;
        background:#fafbfc;
    }
    .upload-preview{
        width:80px;height:80px;object-fit:contain;border-radius:8px;background:#fff;border:1px solid #eef0f2;
    }
    .upload-placeholder{
        width:80px;height:80px;border-radius:8px;background:#fff;border:1px solid #eef0f2;
        display:flex;flex-direction:column;align-items:center;justify-content:center;color:#98a2b3;font-size:.7rem;gap:.25rem;
    }
    .upload-placeholder i{font-size:1.4rem;}
    .upload-box-round{justify-content:flex-start;}
    .upload-preview-round{
        width:80px;height:80px;object-fit:cover;border-radius:50%;border:1px solid #eef0f2;
    }
    .upload-placeholder-round{
        width:80px;height:80px;border-radius:50%;background:#fff;border:1px solid #eef0f2;
        display:flex;align-items:center;justify-content:center;color:#98a2b3;font-size:1.6rem;
    }
    .upload-btn{
        border:1px solid #d0d5dd;border-radius:8px;padding:.4rem .8rem;
        font-size:.85rem;cursor:pointer;background:#fff;color:#344054;transition:.15s;
    }
    .upload-btn:hover{background:#f2f4f7;}
    .upload-btn-sm{padding:.35rem .5rem;}
    .save-bar{
        position:sticky;bottom:0;
        background:#fff;border-top:1px solid #eef0f2;
        padding:1rem 1.25rem;margin-top:1rem;
        border-radius:12px;box-shadow:0 -4px 12px rgba(16,24,40,.04);
        display:flex;align-items:center;justify-content:space-between;gap:1rem;
    }
    .admin-map{
        width:100%;height:260px;border-radius:12px;border:1px solid #eef0f2;z-index:0;
    }
</style>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    function previewImage(input, targetId) {
        if (!input.files || !input.files[0]) return;
        const img = document.getElementById(targetId);
        const placeholder = img.parentElement.querySelector('.upload-placeholder, .upload-placeholder-round');
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('d-none');
        if (placeholder) placeholder.classList.add('d-none');
    }

    // ---- Peta lokasi desa (Leaflet, tanpa API key) ----
    document.addEventListener('DOMContentLoaded', function () {
        const latInput = document.getElementById('inputLat');
        const lngInput = document.getElementById('inputLng');

        // Default: pusat Indonesia, dipakai kalau koordinat belum pernah diisi
        const defaultLat = -2.548926;
        const defaultLng = 118.014863;

        const startLat = parseFloat(latInput.value) || defaultLat;
        const startLng = parseFloat(lngInput.value) || defaultLng;
        const startZoom = (latInput.value && lngInput.value) ? 15 : 5;

        const map = L.map('adminMap').setView([startLat, startLng], startZoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        const marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);

        function updateInputs(lat, lng) {
            latInput.value = lat.toFixed(6);
            lngInput.value = lng.toFixed(6);
        }

        marker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });

        // Kalau input koordinat diketik manual, geser marker & peta mengikuti
        [latInput, lngInput].forEach(function (input) {
            input.addEventListener('change', function () {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (!isNaN(lat) && !isNaN(lng)) {
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], 15);
                }
            });
        });
    });
</script>
@endsection
