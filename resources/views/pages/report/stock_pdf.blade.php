<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 5px; }
        .subtitle { font-size: 14px; margin-bottom: 20px; color: #555; }
    </style>
</head>
<body>
    <div class="text-center">
        <div class="title">LAPORAN STOK BARANG</div>
        <div class="subtitle">PT. Lematang Coal Lestari (LCL)</div>
        <div class="subtitle">Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Part Name</th>
                <th width="25%">Name Part</th>
                <th width="15%">Brand</th>
                <th width="20%">Sisa Stok</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->name_part }}</td>
                <td>{{ $item->brand ?? '-' }}</td>
                <td>{{ $item->stok }} {{ $item->satuan }}</td>
                <td>
                    @if($item->stok <= $item->min_stok)
                        STOK MENIPIS
                    @else
                        Aman
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
