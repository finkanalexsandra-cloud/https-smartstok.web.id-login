<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { background-color: #fce4e4; color: #cc0000; padding: 10px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { padding: 20px 0; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Peringatan: Stok Barang Menipis</h2>
        </div>
        <div class="content">
            <p>Halo,</p>
            <p>Sistem mendeteksi ada barang yang stoknya sudah mencapai batas minimum atau di bawahnya. Mohon segera lakukan pengecekan dan pengadaan ulang untuk barang-barang berikut:</p>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Part Name</th>
                        <th>Name Part</th>
                        <th>Brand</th>
                        <th>Sisa Stok</th>
                        <th>Batas Minimum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->name_part }}</td>
                        <td>{{ $item->brand ?? '-' }}</td>
                        <td style="color: red; font-weight: bold;">{{ $item->stok }} {{ $item->satuan }}</td>
                        <td>{{ $item->min_stok }} {{ $item->satuan }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <p>Email ini disubmit otomatis oleh {{ config('app.name') }}.</p>
        </div>
    </div>
</body>
</html>
