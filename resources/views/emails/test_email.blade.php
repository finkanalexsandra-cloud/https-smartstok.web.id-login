<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { background-color: #e3f2fd; color: #0d47a1; padding: 10px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { padding: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Test Koneksi SMTP</h2>
        </div>
        <div class="content">
            <p>Halo,</p>
            <p>Email ini dikirim untuk memverifikasi bahwa pengaturan SMTP pada aplikasi <strong>Stok LCL</strong> sudah dikonfigurasi dengan benar.</p>
            <p>Jika Anda menerima email ini, berarti sistem sudah siap untuk mengirimkan notifikasi stok barang menipis di masa mendatang.</p>
            <p>Waktu Pengujian: {{ \Carbon\Carbon::now()->format('d M Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
