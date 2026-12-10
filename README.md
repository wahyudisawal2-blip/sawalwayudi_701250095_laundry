# Sistem Manajemen Laundry

MVP aplikasi laundry PHP native untuk tugas UAS Pemrograman Web 2.

## Menjalankan

### Persiapan Database
1. Jalankan Apache dan MySQL dari XAMPP.
2. Buka `http://localhost/phpmyadmin`.
3. Pilih tab Import, lalu pilih file `databes.sql`.
4. Pastikan database `laundry_db` dan tabel `transactions` sudah terbentuk.

### XAMPP
1. Pastikan folder proyek berada di `C:\xampp\htdocs\sawalwayudi_701250095_laundry`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/sawalwayudi_701250095_laundry/`.

### PHP Built-in Server
```powershell
cd C:\xampp\htdocs\sawalwayudi_701250095_laundry
C:\xampp\php\php.exe -S localhost:8000
```
Lalu buka `http://localhost:8000`.

## Data

Data disimpan permanen pada database MySQL/MariaDB `laundry_db`.
Konfigurasi koneksi berada di `classes/Database.php`.

## Struktur

- `index.php`: form, validasi, pemrosesan, koneksi database, dan tampilan.
- `classes/Database.php`: koneksi PDO ke MySQL/MariaDB.
- `classes/LaundryTransaction.php`: class OOP dengan encapsulation dan method perhitungan.
- `databes.sql`: database dan tabel untuk phpMyAdmin.

## Aturan Harga

- Cuci Kering: Rp 5.000/kg
- Cuci Setrika: Rp 7.000/kg
- Express: Rp 10.000/kg
- Diskon 10% untuk berat minimal 5 kg.
- Diskon 15% untuk berat minimal 10 kg.
