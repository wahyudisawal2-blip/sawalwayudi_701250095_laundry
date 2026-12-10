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
    private string $statusPrioritas = 'Normal';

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
        // switch-case memilih tarif per kg berdasarkan jenis layanan.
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

        // if / elseif / else memberi diskon sesuai berat cucian.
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
        // switch-case menentukan estimasi berdasarkan jenis layanan.
        switch ($this->jenisLayanan) {
            case 'Express':
                $this->estimasiHari = 1;
                break;
            case 'Cuci Setrika':
                $this->estimasiHari = $this->beratKg >= 10 ? 3 : 2;
                break;
            case 'Cuci Kering':
                $this->estimasiHari = $this->beratKg >= 10 ? 3 : 2;
                break;
            default:
                $this->estimasiHari = 0;
        }

        return $this->estimasiHari;
    }

    // if / else menentukan prioritas transaksi untuk status/badge.
    public function tentukanStatusPrioritas(): string
    {
        if ($this->jenisLayanan === 'Express') {
            $this->statusPrioritas = 'Prioritas Tinggi';
        } else {
            $this->statusPrioritas = 'Normal';
        }

        return $this->statusPrioritas;
    }

    public function getStatusPrioritas(): string
    {
        return $this->statusPrioritas;
    }

    // Method 3: menghasilkan ringkasan transaksi dalam array asosiatif.
    public function buatRingkasan(): array
    {
        $this->hitungTotalBiaya();
        $this->tentukanEstimasi();
        $this->tentukanStatusPrioritas();

        return [
            'nama_pelanggan' => $this->namaPelanggan,
            'jenis_layanan' => $this->jenisLayanan,
            'berat_kg' => $this->beratKg,
            'status_catatan' => $this->statusCatatan,
            'harga_per_kg' => $this->hargaPerKg,
            'diskon' => $this->diskon,
            'total_biaya' => $this->totalBiaya,
            'estimasi_hari' => $this->estimasiHari,
            'status_prioritas' => $this->statusPrioritas,
        ];
    }
}
