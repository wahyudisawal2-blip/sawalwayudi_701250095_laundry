# Sistem Manajemen Laundry

Aplikasi laundry PHP native untuk tugas UAS Pemrograman Web 2.

Nama repositori yang disarankan: `sawalwayudi_701250095_laundry`

## Menjalankan di Lokal

### Menggunakan XAMPP
1. Aktifkan Apache dan MySQL pada XAMPP.
2. Letakkan folder proyek di `C:\xampp\htdocs\sawalwayudi_701250095_laundry`.
3. Buka `http://localhost/phpmyadmin` dan import `databes.sql`.
4. Buka `http://localhost/sawalwayudi_701250095_laundry/`.

### Menggunakan PHP Built-in Server
```powershell
cd C:\xampp\htdocs\sawalwayudi_701250095_laundry
C:\xampp\php\php.exe -S localhost:8000
```
Buka `http://localhost:8000`.

## Struktur File

- `index.php`: form, validasi, percabangan, session, database, dan tampilan.
- `classes/Laundry.php`: class OOP utama dengan property private, getter/setter, dan method perhitungan.
- `classes/LaundryTransaction.php`: class format dan pemrosesan transaksi lama.
- `classes/Database.php`: koneksi PDO ke MySQL/MariaDB.
- `databes.sql`: database `laundry_db` dan tabel `transactions`.

## Ringkasan Fitur

- Encapsulation menggunakan property private pada class `Laundry`.
- Validasi input dengan `if`.
- Tarif dan estimasi menggunakan `switch-case`.
- Diskon menggunakan `if / elseif / else`.
- Daftar transaksi menggunakan `$_SESSION['daftar_laundry']`.
- Rekap tabel menggunakan `foreach` dan antrean menggunakan `for`.
- Tampilan menggunakan Bootstrap 5 via CDN.

## Aturan Harga

- Cuci Kering: Rp 5.000/kg
- Cuci Setrika: Rp 7.000/kg
- Express: Rp 10.000/kg
- Diskon 10% untuk berat minimal 5 kg.
- Diskon 15% untuk berat minimal 10 kg.
