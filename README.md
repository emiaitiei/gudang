# Aplikasi Gudang (PHP + MySQL)

Skema database menyesuaikan tabel pada `gudang.sql`:
`barang`, `supplier`, `barang_masuk`, `barang_keluar`, dan `user` (untuk login).

## 1) Import database
1. Buat database bernama `gudang`.
2. Import file `gudang.sql` ke database tersebut.

## 2) Siapkan akun login (MD5)
Karena file `gudang.sql` yang ditemukan berisi struktur tabel saja, kamu perlu menambahkan data akun di tabel `user`.

Contoh akun 1 user dengan password MD5:
```sql
INSERT INTO `user` (`username`, `password`, `level`)
VALUES
('admin', MD5('admin123'), 'Admin');
```

## 3) Konfigurasi koneksi MySQL
Ubah koneksi via environment variable (atau set di hosting kamu):
- `DB_HOST` (default: `localhost`)
- `DB_NAME` (default: `gudang`)
- `DB_USER` (default: `root`)
- `DB_PASS` (default: kosong)

Lokasinya ada di: `config/db.php`.

## 4) Menjalankan (PHP built-in server)
Jalankan dari folder workspace, misal:
```powershell
php -S localhost:8000
```

Lalu buka:
- `http://localhost:8000/gudang-web/login.php`

## Fitur utama
- Login dengan `username` + `password` dari tabel `user`
- Role:
  - `Admin`: bisa CRUD `barang` dan `supplier`
  - `Petugas`: hanya bisa lihat data master, tapi bisa input transaksi masuk/keluar
- Transaksi masuk (`barang_masuk`) otomatis menambah `stok`
- Transaksi keluar (`barang_keluar`) otomatis mengurangi `stok` (dicek tidak boleh melebihi stok)

