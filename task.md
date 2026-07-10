# Task List: Aplikasi Pengelolaan Stok Barang PT. LCL

## Ringkasan Proyek
Aplikasi berbasis website untuk Departemen Plant dan Logistik PT. Lematang Coal Lestari (LCL).

## Daftar Tugas

### 1. Pengembangan Database & Model
- [x] Buat migrasi untuk tabel `items` (id, nama, kode, stok, unit, min_stok).
- [x] Buat migrasi untuk tabel `stock_transactions` (id, item_id, user_id, type: IN/OUT, qty, tgl).
- [x] Update tabel `users` untuk mendukung multi-role (Admin, Supervisor, Warehouse).
- [x] Definisi Relasi Model `Item` <-> `StockTransaction`.

### 2. Autentikasi & Otorisasi
- [x] Implementasi Login multi-role.
- [x] Middleware untuk pembatasan akses menu (Admin vs User).

### 3. Modul Master Data Barang
- [x] CRUD Barang (Tambah, Edit, Hapus, Detail).
- [x] Integrasi UI Mazer untuk list barang.

### 4. Modul Transaksi Stok
- [x] Form Stok Masuk (Menambah stok barang).
- [x] Form Stok Keluar (Mengurangi stok barang dengan validasi).
- [x] Logika Notifikasi: Alert jika stok <= `min_stok`.

### 5. Modul Laporan
- [x] Laporan Stok Barang (Sisa stok saat ini).
- [x] Laporan Barang Masuk (History transaksi IN).
- [x] Laporan Barang Keluar (History transaksi OUT).
- [x] Fitur Export (PDF/Excel).

### 6. Dokumentasi & UI
- [ ] Alur Skema Sistem (Penjelasan & Diagram Mermaid).
- [ ] Dashboard Overview (Statistik & Notifikasi Stok Menipis).
- [ ] Logout & Final Testing.

