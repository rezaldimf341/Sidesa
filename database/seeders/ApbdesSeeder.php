<?php

namespace Database\Seeders;

use App\Models\Apbdes;
use Illuminate\Database\Seeder;

class ApbdesSeeder extends Seeder
{
    public function run(): void
    {
        $tahun = 2025;

        // Bantuan untuk membuat item dan mengembalikan id-nya
        $buat = function (array $data) use ($tahun) {
            $data['tahun_anggaran'] = $tahun;
            return Apbdes::create($data)->id;
        };

        // ==================== 4. PENDAPATAN DESA ====================
        $pendapatan = $buat([
            'kode' => '4', 'uraian' => 'Pendapatan Desa', 'jumlah' => 890549900.00,
            'keterangan' => 'Total Pendapatan', 'jenis' => 'pendapatan', 'level' => 1, 'urutan' => 1,
        ]);

        $buat(['kode' => '4.1', 'uraian' => 'Dana Desa (DD)', 'jumlah' => 706382800.00, 'keterangan' => 'Transfer Pusat', 'jenis' => 'pendapatan', 'level' => 2, 'parent_id' => $pendapatan, 'urutan' => 1]);
        $buat(['kode' => '4.2', 'uraian' => 'Bagi Hasil Pajak & Retribusi Daerah', 'jumlah' => 94167100.00, 'keterangan' => 'Transfer Kab/Kota', 'jenis' => 'pendapatan', 'level' => 2, 'parent_id' => $pendapatan, 'urutan' => 2]);
        $buat(['kode' => '4.3', 'uraian' => 'Pendapatan Asli Desa (PADes)', 'jumlah' => 90000000.00, 'keterangan' => 'Pendapatan Asli', 'jenis' => 'pendapatan', 'level' => 2, 'parent_id' => $pendapatan, 'urutan' => 3]);

        // ==================== 5. BELANJA DESA ====================
        $belanja = $buat([
            'kode' => '5', 'uraian' => 'Belanja Desa', 'jumlah' => 965898984.00,
            'keterangan' => 'Total Belanja', 'jenis' => 'belanja', 'level' => 1, 'urutan' => 2,
        ]);

        // ---- 5.1 Bidang Penyelenggaraan Pemerintahan Desa ----
        $bidang1 = $buat(['kode' => '5.1', 'uraian' => 'Bidang Penyelenggaraan Pemerintahan Desa', 'jumlah' => 569723784.00, 'keterangan' => 'Bidang 1', 'jenis' => 'belanja', 'level' => 2, 'parent_id' => $belanja, 'urutan' => 1]);
        $rincian1 = [
            ['5.1.1', 'Siltap dan Tunjangan Kades', 55200000.00],
            ['5.1.2', 'Siltap dan Tunjangan Perangkat Desa', 211020000.00],
            ['5.1.3', 'Penyediaan Ketetapan/Kerajian Kepala Desa dan Perangkat', 1437864.00],
            ['5.1.4', 'Operasional Pemerintah Desa', 116108820.00],
            ['5.1.5', 'Tunjangan BPD', 42000000.00],
            ['5.1.6', 'Penyediaan Operasional Pemdes (Sumber Dana Desa)', 9000000.00],
            ['5.1.7', 'Penyediaan Ketetapan/Kerajinan BPD', 840000.00],
            ['5.1.8', 'Operasional BPD', 13500000.00],
            ['5.1.9', 'Insentif Operasional RT/RW', 13200000.00],
            ['5.1.10', 'Penyediaan Sarana (Aset Tetap) Perkantoran', 20000000.00],
            ['5.1.11', 'Belanja Pemeliharaan Gedung/Prasarana Kantor Desa', 60417100.00],
            ['5.1.12', 'Rincian Belanja Lainnya', 24000000.00],
        ];
        foreach ($rincian1 as $i => [$kode, $uraian, $jumlah]) {
            $buat(['kode' => $kode, 'uraian' => $uraian, 'jumlah' => $jumlah, 'jenis' => 'belanja', 'level' => 3, 'parent_id' => $bidang1, 'urutan' => $i + 1]);
        }

        // ---- 5.2 Bidang Pelaksanaan Pembangunan Desa ----
        $bidang2 = $buat(['kode' => '5.2', 'uraian' => 'Bidang Pelaksanaan Pembangunan Desa', 'jumlah' => 298425200.00, 'keterangan' => 'Bidang 2', 'jenis' => 'belanja', 'level' => 2, 'parent_id' => $belanja, 'urutan' => 2]);
        $rincian2 = [
            ['5.2.1', 'Belanja Insentif/Honorarium KMP dan Operasional KPM', 9660000.00],
            ['5.2.2', 'Belanja PMT Posyandu', 7600000.00],
            ['5.2.3', 'Belanja PMT Ibu Hamil', 2000000.00],
            ['5.2.4', 'Belanja PMT Stunting', 2500000.00],
            ['5.2.5', 'Belanja Insentif/Honorarium Kader Posyandu, Posbindu & Lansia', 16800000.00],
            ['5.2.6', 'Pelatihan KPM', 1260000.00],
            ['5.2.7', 'Pekerjaan Perkerasan Jalan Tani Bocci-Bocci (Vol 718 M)', 80048000.00],
            ['5.2.8', 'Pekerjaan Perintisan Jalan Alau Salo (Vol 717 M)', 154768000.00],
            ['5.2.9', 'Belanja Pengadaan Barang/Prasarana Posyandu (SILPA 2025)', 1001200.00],
            ['5.2.10', 'Pemeliharaan/Pengadaan Kelengkapan Mobil Pelayanan Desa', 8000000.00],
            ['5.2.11', 'Belanja Pengadaan/Pemeliharaan Lampu Jalan', 16000000.00],
            ['5.2.12', 'Belanja Pengadaan Papan Struktur Desa Sehat', 1800000.00],
        ];
        foreach ($rincian2 as $i => [$kode, $uraian, $jumlah]) {
            $keterangan = in_array($kode, ['5.2.7', '5.2.8']) ? 'Fisik' : null;
            $buat(['kode' => $kode, 'uraian' => $uraian, 'jumlah' => $jumlah, 'keterangan' => $keterangan, 'jenis' => 'belanja', 'level' => 3, 'parent_id' => $bidang2, 'urutan' => $i + 1]);
        }

        // ---- 5.3 Bidang Pembinaan Masyarakat ----
        $bidang3 = $buat(['kode' => '5.3', 'uraian' => 'Bidang Pembinaan Masyarakat', 'jumlah' => 49800000.00, 'keterangan' => 'Bidang 3', 'jenis' => 'belanja', 'level' => 2, 'parent_id' => $belanja, 'urutan' => 3]);
        $rincian3 = [
            ['5.3.1', 'Belanja Sarana Perlengkapan Olahraga', 6000000.00],
            ['5.3.2', 'Honorarium/Insentif Pegawai Syara & Guru Mengaji', 34800000.00],
            ['5.3.3', 'Pembinaan PKK', 4000000.00],
            ['5.3.4', 'Operasional Majelis Taklim', 4000000.00],
        ];
        foreach ($rincian3 as $i => [$kode, $uraian, $jumlah]) {
            $buat(['kode' => $kode, 'uraian' => $uraian, 'jumlah' => $jumlah, 'jenis' => 'belanja', 'level' => 3, 'parent_id' => $bidang3, 'urutan' => $i + 1]);
        }

        // ---- 5.4 Bidang Pemberdayaan Masyarakat ----
        $bidang4 = $buat(['kode' => '5.4', 'uraian' => 'Bidang Pemberdayaan Masyarakat', 'jumlah' => 22750000.00, 'keterangan' => 'Bidang 4', 'jenis' => 'belanja', 'level' => 2, 'parent_id' => $belanja, 'urutan' => 4]);
        $rincian4 = [
            ['5.4.1', 'Peningkatan Kapasitas SDM Kepala Desa', 4500000.00],
            ['5.4.2', 'Peningkatan Kapasitas SDM Perangkat Desa', 9500000.00],
            ['5.4.3', 'Peningkatan Kapasitas SDM BPD', 4500000.00],
            ['5.4.4', 'Pelatihan Pengelola Kegiatan', 3000000.00],
            ['5.4.5', 'Pelatihan Pengelolaan BUMDes', 1250000.00],
        ];
        foreach ($rincian4 as $i => [$kode, $uraian, $jumlah]) {
            $buat(['kode' => $kode, 'uraian' => $uraian, 'jumlah' => $jumlah, 'jenis' => 'belanja', 'level' => 3, 'parent_id' => $bidang4, 'urutan' => $i + 1]);
        }

        // ---- 5.5 Bidang Penanggulangan Bencana, Darurat & Mendesak ----
        $bidang5 = $buat(['kode' => '5.5', 'uraian' => 'Bidang Penanggulangan Bencana, Darurat & Mendesak', 'jumlah' => 25200000.00, 'keterangan' => 'Bidang 5', 'jenis' => 'belanja', 'level' => 2, 'parent_id' => $belanja, 'urutan' => 5]);
        $buat(['kode' => '5.5.1', 'uraian' => 'BLT-DD', 'jumlah' => 25200000.00, 'jenis' => 'belanja', 'level' => 3, 'parent_id' => $bidang5, 'urutan' => 1]);

        // ==================== 6. PEMBIAYAAN ====================
        $pembiayaan = $buat(['kode' => '6', 'uraian' => 'Pembiayaan', 'jumlah' => 74349084.00, 'keterangan' => 'SiLPA', 'jenis' => 'pembiayaan', 'level' => 1, 'urutan' => 3]);
        $buat(['kode' => '6.1', 'uraian' => 'Sisa Lebih Perhitungan Anggaran (SiLPA) Tahun 2025', 'jumlah' => 74349084.00, 'jenis' => 'pembiayaan', 'level' => 2, 'parent_id' => $pembiayaan, 'urutan' => 1]);
    }
}
