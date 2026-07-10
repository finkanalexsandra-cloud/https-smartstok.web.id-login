<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Keluar</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 5px; }
        .subtitle { font-size: 14px; margin-bottom: 5px; color: #555; }
    </style>
</head>
<body>
    <div class="text-center">
        <div class="title">LAPORAN STOK KELUAR</div>
        <div class="subtitle">PT. Lematang Coal Lestari (LCL)</div>
        @if(request('start_date') && request('end_date'))
            <div class="subtitle">Periode: {{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}</div>
        @endif
        <div class="subtitle" style="margin-bottom: 20px;">Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Tanggal</th>
                <th width="12%">No WRS</th>
                <th width="10%">Dept</th>
                <th width="10%">Part Name</th>
                <th width="16%">Name Part</th>
                <th width="10%">Brand</th>
                <th width="12%">Jumlah</th>
                <th width="15%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $trx)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tgl)->format('d-m-Y') }}</td>
                <td>{{ $trx->no_wrs ?? '-' }}</td>
                <td>{{ $trx->dept ?? '-' }}</td>
                <td>{{ $trx->item->kode ?? '-' }}</td>
                <td>{{ $trx->item->name_part ?? 'Barang Terhapus' }}</td>
                <td>{{ $trx->item->brand ?? '-' }}</td>
                <td>{{ $trx->qty }} {{ $trx->item->satuan ?? '' }}</td>
                <td>{{ $trx->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
