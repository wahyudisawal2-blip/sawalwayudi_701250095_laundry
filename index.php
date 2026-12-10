<?php
session_start();

// $_SESSION menyimpan riwayat transaksi sementara saat browser/sesi masih aktif.
if (!isset($_SESSION['daftar_laundry'])) {
    $_SESSION['daftar_laundry'] = [];
}

// Tombol reset menghapus riwayat sesi untuk pengujian.
if (($_GET['aksi'] ?? '') === 'reset') {
    $_SESSION['daftar_laundry'] = [];
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/classes/LaundryTransaction.php';
require_once __DIR__ . '/classes/Laundry.php';
require_once __DIR__ . '/classes/Database.php';

// Object: instansiasi class Laundry sebagai contoh penerapan encapsulation.
$laundry = new Laundry();
$laundry->setNamaPelanggan('Contoh Pelanggan');
$laundry->setJenisLayanan('Cuci Setrika');
$laundry->setBeratKg(6);
$laundry->setStatusCatatan('Sedang dicuci');
$laundryRingkasan = $laundry->buatRingkasan();

$errors = [];
$latestTransaction = null;
$latestLaundrySummary = null;
$transactions = [];
$allowedServices = ['Cuci Kering', 'Cuci Setrika', 'Express'];

try {
    $pdo = (new Database())->connect();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $customerName = trim($_POST['customer_name'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $weightInput = trim($_POST['weight'] ?? '');
        $note = trim($_POST['note'] ?? '');

        // Validasi input dengan if.
        if ($customerName === '') {
            $errors[] = 'Nama pelanggan wajib diisi.';
        }

        if (!is_numeric($weightInput) || (float) $weightInput <= 0) {
            $errors[] = 'Berat cucian harus berupa angka lebih dari 0.';
        }

        if (!in_array($service, $allowedServices, true)) {
            $errors[] = 'Jenis layanan tidak valid.';
        }

        if (empty($errors)) {
            $weight = (float) $weightInput;

            // Integrasi Update 3: setter mengirim data valid ke object Laundry.
            $laundryTransaction = new Laundry();
            $laundryTransaction->setNamaPelanggan($customerName);
            $laundryTransaction->setJenisLayanan($service);
            $laundryTransaction->setBeratKg($weight);
            $laundryTransaction->setStatusCatatan($note);

            // Method menghitung tarif, diskon, estimasi, dan status prioritas.
            $latestLaundrySummary = $laundryTransaction->buatRingkasan();

            // Instansiasi object lama tetap dipakai untuk format penyimpanan database.
            $transaction = new LaundryTransaction($customerName, $service, $weight, $note);

            $queueStatement = $pdo->query('SELECT COUNT(*) AS total FROM transactions');
            $queueNumber = (int) $queueStatement->fetchColumn() + 1;
            $latestTransaction = $transaction->formatTransaction($queueNumber);

            // Prepared statement menyimpan data dengan aman ke database.
            $insert = $pdo->prepare(
                'INSERT INTO transactions
                (customer_name, service, weight, note, price_per_kg, discount, total, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $insert->execute([
                $transaction->getCustomerName(),
                $transaction->getService(),
                $transaction->getWeight(),
                $note !== '' ? $note : null,
                $latestTransaction['harga_per_kg'],
                $latestTransaction['diskon'],
                $latestTransaction['total'],
                $latestTransaction['status'],
            ]);

            $latestId = (int) $pdo->lastInsertId();
            $latestTransaction['nomor'] = $latestId;

            // Menyimpan transaksi valid ke daftar session.
            $_SESSION['daftar_laundry'][] = [
                'nomor' => $latestId,
                'nama' => $latestLaundrySummary['nama_pelanggan'],
                'layanan' => $latestLaundrySummary['jenis_layanan'],
                'berat' => $latestLaundrySummary['berat_kg'],
                'diskon' => $latestLaundrySummary['diskon'],
                'estimasi' => $latestLaundrySummary['estimasi_hari'],
                'status' => $latestLaundrySummary['status_prioritas'],
                'total' => $latestLaundrySummary['total_biaya'],
            ];
        }
    }

    // Membaca semua transaksi terbaru untuk ditampilkan sebagai tabel rekap.
    $transactions = $pdo->query('SELECT * FROM transactions ORDER BY id DESC')->fetchAll();
} catch (PDOException $exception) {
    $errors[] = 'Database belum bisa dibuka. Pastikan MySQL aktif dan database laundry_db sudah di-import.';
}

function formatRupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

$grandTotal = 0;
$totalBerat = 0;
$totalTransaksi = count($_SESSION['daftar_laundry']);
// foreach menghitung jumlah transaksi, pendapatan, dan berat dengan fallback nilai kosong.
foreach ($_SESSION['daftar_laundry'] as $item) {
    $grandTotal += (int) ($item['total'] ?? 0);
    $totalBerat += (float) ($item['berat'] ?? 0);
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Sistem Manajemen Laundry</span>
    </div>
</nav>

<main class="container pb-5">
    <div class="card shadow-sm border-primary mb-4">
        <div class="card-header bg-primary text-white">Contoh Object dan Encapsulation (Class Laundry)</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Nama:</strong> <?= htmlspecialchars($laundry->getNamaPelanggan(), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Layanan:</strong> <?= htmlspecialchars($laundry->getJenisLayanan(), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-1"><strong>Berat:</strong> <?= number_format($laundry->getBeratKg(), 1, ',', '.') ?> kg</p>
                    <p class="mb-1"><strong>Status/Catatan:</strong> <?= htmlspecialchars($laundry->getStatusCatatan(), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Harga/kg:</strong> <?= formatRupiah($laundry->getHargaPerKg()) ?></p>
                    <p class="mb-1"><strong>Diskon:</strong> <?= formatRupiah($laundry->getDiskon()) ?></p>
                    <p class="mb-1"><strong>Total:</strong> <?= formatRupiah($laundry->getTotalBiaya()) ?></p>
                    <p class="mb-1"><strong>Estimasi:</strong> <?= $laundry->getEstimasiHari() ?> hari</p>
                    <p class="mb-0"><strong>Prioritas:</strong> <?= htmlspecialchars($laundry->getStatusPrioritas(), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Data belum dapat diproses:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><h5 class="mb-0">Input Transaksi</h5></div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?= htmlspecialchars($_POST['customer_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="service" class="form-label">Jenis Layanan</label>
                            <select class="form-select" id="service" name="service">
                                <?php
                                $selectedService = $_POST['service'] ?? '';
                                foreach ($allowedServices as $option):
                                ?>
                                    <option value="<?= $option ?>" <?= $selectedService === $option ? 'selected' : '' ?>><?= $option ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="weight" class="form-label">Berat Cucian (kg)</label>
                            <input type="number" step="0.1" min="0.1" class="form-control" id="weight" name="weight" value="<?= htmlspecialchars($_POST['weight'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Status / Catatan</label>
                            <input type="text" class="form-control" id="note" name="note" placeholder="Contoh: Pisahkan warna" value="<?= htmlspecialchars($_POST['note'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Proses Laundry</button>
                        <a href="index.php?aksi=reset" class="btn btn-outline-danger w-100 mt-2">Reset Riwayat Sesi</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <?php if ($latestTransaction): ?>
                <div class="card shadow-sm border-success mb-4">
                    <div class="card-header bg-success text-white">Ringkasan Transaksi Terbaru</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Nomor Antrian:</strong> #<?= $latestTransaction['nomor'] ?></p>
                                <p class="mb-1"><strong>Pelanggan:</strong> <?= htmlspecialchars((string) $latestTransaction['nama'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="mb-1"><strong>Layanan:</strong> <?= htmlspecialchars((string) $latestTransaction['layanan'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="mb-1"><strong>Berat:</strong> <?= number_format($latestTransaction['berat'], 1, ',', '.') ?> kg</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Diskon:</strong> <?= formatRupiah($latestTransaction['diskon']) ?></p>
                                <p class="mb-1"><strong>Total:</strong> <?= formatRupiah($latestTransaction['total']) ?></p>
                                <p class="mb-1"><strong>Status:</strong> <span class="badge text-bg-<?= htmlspecialchars((string) $latestTransaction['status_class'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $latestTransaction['status'], ENT_QUOTES, 'UTF-8') ?></span></p>
                                <p class="mb-0"><strong>Catatan:</strong> <?= htmlspecialchars((string) $latestTransaction['catatan'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-secondary">Belum ada transaksi diproses.</div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['daftar_laundry'])): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">Nomor Antrean Transaksi Sesi</div>
                    <div class="card-body">
                        <?php
                        // Perulangan for menampilkan nomor antrean 1 sampai jumlah transaksi sesi.
                        for ($nomor = 1; $nomor <= count($_SESSION['daftar_laundry']); $nomor++):
                        ?>
                            <span class="badge text-bg-light border me-1">Antrean #<?= $nomor ?></span>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($latestLaundrySummary): ?>
                <div class="card shadow-sm border-info mb-4">
                    <div class="card-header bg-info text-dark">Ringkasan Hasil Logika Object Laundry</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Pelanggan:</strong> <?= htmlspecialchars((string) $latestLaundrySummary['nama_pelanggan'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="mb-1"><strong>Layanan:</strong> <?= htmlspecialchars((string) $latestLaundrySummary['jenis_layanan'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="mb-1"><strong>Berat:</strong> <?= number_format($latestLaundrySummary['berat_kg'], 1, ',', '.') ?> kg</p>
                                <p class="mb-1"><strong>Catatan:</strong> <?= htmlspecialchars($latestLaundrySummary['status_catatan'] !== '' ? (string) $latestLaundrySummary['status_catatan'] : '-', ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Diskon:</strong> <?= formatRupiah($latestLaundrySummary['diskon']) ?></p>
                                <p class="mb-1"><strong>Total Akhir:</strong> <?= formatRupiah($latestLaundrySummary['total_biaya']) ?></p>
                                <p class="mb-1"><strong>Estimasi:</strong> <?= $latestLaundrySummary['estimasi_hari'] ?> hari</p>
                                <p class="mb-0"><strong>Prioritas:</strong>
                                    <?php if ($latestLaundrySummary['status_prioritas'] === 'Prioritas Tinggi'): ?>
                                        <span class="badge text-bg-danger">Prioritas Tinggi</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Normal</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <small class="text-muted d-block">Total Transaksi</small>
                            <strong class="fs-5"><?= $totalTransaksi ?></strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <small class="text-muted d-block">Total Berat</small>
                            <strong class="fs-5"><?= number_format($totalBerat, 1, ',', '.') ?> kg</strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <small class="text-muted d-block">Total Pendapatan</small>
                            <strong class="fs-5"><?= formatRupiah($grandTotal) ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Rekap Transaksi</h5>
                    <div class="text-end">
                        <strong>Total Pendapatan: <?= formatRupiah($grandTotal) ?></strong><br>
                        <span>Total Berat: <?= number_format($totalBerat, 1, ',', '.') ?> kg</span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Berat</th>
                                <th>Diskon</th>
                                <th>Estimasi</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($_SESSION['daftar_laundry'])): ?>
                                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data laundry.</td></tr>
                            <?php else: ?>
                                <?php foreach ($_SESSION['daftar_laundry'] as $item): ?>
                                    <tr>
                                        <td>#<?= (int) ($item['nomor'] ?? 0) ?></td>
                                        <td><?= htmlspecialchars((string) ($item['nama'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) ($item['layanan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= number_format((float) ($item['berat'] ?? 0), 1, ',', '.') ?> kg</td>
                                        <td><?= formatRupiah((int) ($item['diskon'] ?? 0)) ?></td>
                                        <td><?= (int) ($item['estimasi'] ?? 0) ?> hari</td>
                                        <td>
                                            <?php if (($item['status'] ?? '') === 'Prioritas Tinggi'): ?>
                                                <span class="badge text-bg-danger">Prioritas Tinggi</span>
                                            <?php else: ?>
                                                <span class="badge text-bg-secondary">Normal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= formatRupiah((int) ($item['total'] ?? 0)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
