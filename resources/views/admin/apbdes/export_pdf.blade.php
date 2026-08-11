<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>APBDes {{ $tahun }}</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        h2 { text-align: center; margin-bottom: 2px; }
        p.sub { text-align: center; margin-top: 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; }
        th { background: #eef7f0; text-align: left; }
        td.num { text-align: right; }
        tr.level-1 { background: #e8f5e9; font-weight: bold; }
        tr.level-2 { background: #f8f9fa; font-weight: bold; }
        .indent { color: #999; }
    </style>
</head>
<body>
    <h2>Laporan APBDes</h2>
    <p class="sub">Tahun Anggaran {{ $tahun }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">Kode</th>
                <th style="width: 38%;">Uraian Account</th>
                <th style="width: 18%;">Jumlah (Rp)</th>
                <th style="width: 12%;">Jenis</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr class="level-{{ $item->level }}">
                    <td>{{ $item->kode }}</td>
                    <td>
                        @if($item->level > 1)
                            <span class="indent">{{ str_repeat('— ', $item->level - 1) }}</span>
                        @endif
                        {{ $item->uraian }}
                    </td>
                    <td class="num">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">Tidak ada data untuk tahun {{ $tahun }}</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>