<?php

// Class Laundry mengelola satu data transaksi menggunakan encapsulation.
class Laundry
{
    // Semua properti utama dibuat private agar hanya dapat diubah lewat method publik.
    private string $namaPelanggan = '';
    private string $jenisLayanan = '';
    private float $beratKg = 0;
    private string $statusCatatan = '';
    private int $hargaPerKg = 0;
    private int $diskon = 0;
    private int $totalBiaya = 0;
    private int $estimasiHari = 0;

    // Getter dan Setter: mengakses serta mengubah properti private dengan aman.
    public function setNamaPelanggan(string $namaPelanggan): void
    {
        $this->namaPelanggan = $namaPelanggan;
    }

    public function getNamaPelanggan(): string
    {
        return $this->namaPelanggan;
    }

    public function setJenisLayanan(string $jenisLayanan): void
    {
        $this->jenisLayanan = $jenisLayanan;
    }

    public function getJenisLayanan(): string
    {
        return $this->jenisLayanan;
    }

    public function setBeratKg(float $beratKg): void
    {
        $this->beratKg = $beratKg;
    }

    public function getBeratKg(): float
    {
        return $this->beratKg;
    }

    public function setStatusCatatan(string $statusCatatan): void
    {
        $this->statusCatatan = $statusCatatan;
    }

    public function getStatusCatatan(): string
    {
        return $this->statusCatatan;
    }

    public function setHargaPerKg(int $hargaPerKg): void
    {
        $this->hargaPerKg = $hargaPerKg;
    }

    public function getHargaPerKg(): int
    {
        return $this->hargaPerKg;
    }

    public function setDiskon(int $diskon): void
    {
        $this->diskon = $diskon;
    }

    public function getDiskon(): int
    {
        return $this->diskon;
    }

    public function setTotalBiaya(int $totalBiaya): void
    {
        $this->totalBiaya = $totalBiaya;
    }

    public function getTotalBiaya(): int
    {
        return $this->totalBiaya;
    }

    public function setEstimasiHari(int $estimasiHari): void
    {
        $this->estimasiHari = $estimasiHari;
    }

    public function getEstimasiHari(): int
    {
        return $this->estimasiHari;
    }

    // Method 1: menghitung tarif layanan, diskon, dan total biaya.
    public function hitungTotalBiaya(): int
    {
        switch ($this->jenisLayanan) {
            case 'Cuci Kering':
                $this->hargaPerKg = 5000;
                break;
            case 'Cuci Setrika':
                $this->hargaPerKg = 7000;
                break;
            case 'Express':
                $this->hargaPerKg = 10000;
                break;
            default:
                $this->hargaPerKg = 0;
        }

        $subtotal = (int) round($this->beratKg * $this->hargaPerKg);

        if ($this->beratKg >= 10) {
            $this->diskon = (int) round($subtotal * 0.15);
        } elseif ($this->beratKg >= 5) {
            $this->diskon = (int) round($subtotal * 0.10);
        } else {
            $this->diskon = 0;
        }

        $this->totalBiaya = $subtotal - $this->diskon;
        return $this->totalBiaya;
    }

    // Method 2: menentukan estimasi pengerjaan berdasarkan layanan dan berat.
    public function tentukanEstimasi(): int
    {
        if ($this->jenisLayanan === 'Express') {
            $this->estimasiHari = 1;
        } elseif ($this->beratKg >= 10) {
            $this->estimasiHari = 3;
        } else {
            $this->estimasiHari = 2;
        }

        return $this->estimasiHari;
    }

    // Method 3: menghasilkan ringkasan transaksi dalam array asosiatif.
    public function buatRingkasan(): array
    {
        $this->hitungTotalBiaya();
        $this->tentukanEstimasi();

        return [
            'nama_pelanggan' => $this->namaPelanggan,
            'jenis_layanan' => $this->jenisLayanan,
            'berat_kg' => $this->beratKg,
            'status_catatan' => $this->statusCatatan,
            'harga_per_kg' => $this->hargaPerKg,
            'diskon' => $this->diskon,
            'total_biaya' => $this->totalBiaya,
            'estimasi_hari' => $this->estimasiHari,
        ];
    }
}
