<?php

// Class ini bertanggung jawab mengolah satu transaksi laundry.
class LaundryTransaction
{
    // Encapsulation: properti dibuat private dan diakses melalui getter/setter.
    private string $customerName;
    private string $service;
    private float $weight;
    private string $note;

    public function __construct(string $customerName, string $service, float $weight, string $note = '')
    {
        $this->customerName = $customerName;
        $this->service = $service;
        $this->weight = $weight;
        $this->note = $note;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    public function setCustomerName(string $customerName): void
    {
        $this->customerName = $customerName;
    }

    public function getService(): string
    {
        return $this->service;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function getNote(): string
    {
        return $this->note;
    }

    // Method 1: switch-case menentukan harga per kg berdasarkan jenis layanan.
    public function getPricePerKg(): int
    {
        switch ($this->service) {
            case 'Cuci Kering':
                return 5000;
            case 'Cuci Setrika':
                return 7000;
            case 'Express':
                return 10000;
            default:
                return 0;
        }
    }

    // Method 2: if / elseif / else menghitung diskon berdasarkan berat.
    public function calculateDiscount(): int
    {
        $subtotal = (int) round($this->weight * $this->getPricePerKg());

        if ($this->weight >= 10) {
            return (int) round($subtotal * 0.15);
        } elseif ($this->weight >= 5) {
            return (int) round($subtotal * 0.10);
        } else {
            return 0;
        }
    }

    public function calculateTotal(): int
    {
        $subtotal = (int) round($this->weight * $this->getPricePerKg());
        return $subtotal - $this->calculateDiscount();
    }

    // Method 3: if / elseif / else menentukan estimasi dan status.
    public function determineStatus(): array
    {
        if ($this->service === 'Express') {
            return ['label' => 'Siap dalam 1 hari', 'class' => 'danger'];
        } elseif ($this->weight >= 10) {
            return ['label' => 'Diproses 3 hari', 'class' => 'warning'];
        } else {
            return ['label' => 'Diproses 2 hari', 'class' => 'success'];
        }
    }

    // Method 4: memformat data menjadi array siap ditampilkan dan disimpan.
    public function formatTransaction(int $queueNumber): array
    {
        $status = $this->determineStatus();

        return [
            'nomor' => $queueNumber,
            'nama' => htmlspecialchars($this->customerName, ENT_QUOTES, 'UTF-8'),
            'layanan' => $this->service,
            'berat' => $this->weight,
            'catatan' => htmlspecialchars($this->note !== '' ? $this->note : '-', ENT_QUOTES, 'UTF-8'),
            'harga_per_kg' => $this->getPricePerKg(),
            'diskon' => $this->calculateDiscount(),
            'total' => $this->calculateTotal(),
            'status' => $status['label'],
            'status_class' => $status['class'],
        ];
    }
}
