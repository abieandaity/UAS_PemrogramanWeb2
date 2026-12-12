<?php

require_once "Keuangan.php";

// Membuat Object
$keuangan = new Keuangan();

$pesan = "";

// PROSES INPUT DATA
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $jenis = $_POST["jenis"] ?? "";
    $keterangan = $_POST["keterangan"] ?? "";
    $nominal = $_POST["nominal"] ?? "";

    $pesan = $keuangan->tambahTransaksi(
        $jenis,
        $keterangan,
        $nominal
    );
}

// Mengambil data untuk output
$pemasukan = $keuangan->hitungTotal("pemasukan");
$pengeluaran = $keuangan->hitungTotal("pengeluaran");
$saldo = $keuangan->hitungSaldo();

$transaksi = $keuangan->tampilkanTransaksi();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Keuangan</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-body: #f4f6f9;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --card-radius: 16px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            padding-bottom: 3rem;
        }

        /* Navbar / Header */
        .app-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.25rem 0;
            margin-bottom: 2rem;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* Cards */
        .custom-card {
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
        }

        /* Icon Box in Stat Cards */
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .icon-income {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .icon-expense {
            background-color: #fee2e2;
            color: #dc2626;
        }

        /* Card Saldo Utama dengan Gradasi Modern */
        .card-saldo {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            border: none;
        }

        .card-saldo .icon-box {
            background: rgba(255, 255, 255, 0.12);
            color: #38bdf8;
        }

        /* Form Styling */
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 0.65rem 0.95rem;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
            font-weight: 600;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .btn-submit {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            transition: all 0.2s;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #1d4ed8, #4338ca);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.25);
        }

        /* Table Styling */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.25rem;
        }

        .table-custom tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.925rem;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Soft Badges */
        .badge-soft-success {
            background-color: #dcfce7;
            color: #15803d;
            font-weight: 600;
            padding: 0.45em 0.8em;
            border-radius: 8px;
        }

        .badge-soft-danger {
            background-color: #fee2e2;
            color: #b91c1c;
            font-weight: 600;
            padding: 0.45em 0.8em;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <!-- TOP HEADER -->
    <header class="app-header">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="brand-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Sistem Informasi Keuangan</h5>
                        <small class="text-muted">Catat dan pantau arus kas secara real-time</small>
                    </div>
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill d-none d-sm-inline-block">
                    <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
                </span>
            </div>
        </div>
    </header>

    <div class="container">

        <!-- OUTPUT PESAN / NOTIFIKASI -->
        <?php if (!empty($pesan)) : ?>
            <div class="alert alert-primary alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($pesan) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- RINGKASAN KEUANGAN -->
        <div class="row g-4 mb-4">

            <!-- Pemasukan -->
            <div class="col-md-4">
                <div class="custom-card stat-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted fw-semibold small text-uppercase">Total Pemasukan</span>
                        <div class="icon-box icon-income">
                            <i class="bi bi-arrow-down-left"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-success mb-0">
                        Rp <?= number_format($pemasukan, 0, ',', '.') ?>
                    </h3>
                </div>
            </div>

            <!-- Pengeluaran -->
            <div class="col-md-4">
                <div class="custom-card stat-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted fw-semibold small text-uppercase">Total Pengeluaran</span>
                        <div class="icon-box icon-expense">
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-danger mb-0">
                        Rp <?= number_format($pengeluaran, 0, ',', '.') ?>
                    </h3>
                </div>
            </div>

            <!-- Saldo Akhir -->
            <div class="col-md-4">
                <div class="custom-card stat-card card-saldo p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-white-50 fw-semibold small text-uppercase">Saldo Akhir</span>
                        <div class="icon-box">
                            <i class="bi bi-safe2"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0">
                        Rp <?= number_format($saldo, 0, ',', '.') ?>
                    </h3>
                </div>
            </div>

        </div>

        <!-- KONTEN UTAMA: FORM (KIRI) & TABEL (KANAN) -->
        <div class="row g-4">

            <!-- FORM INPUT TRANSAKSI -->
            <div class="col-lg-4">
                <div class="custom-card p-4">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-plus-circle-fill text-primary fs-5"></i>
                        <h5 class="fw-bold mb-0">Input Transaksi</h5>
                    </div>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Jenis Transaksi</label>
                            <select name="jenis" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="pemasukan">Pemasukan (+)</option>
                                <option value="pengeluaran">Pengeluaran (-)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text"
                                   name="keterangan"
                                   class="form-control"
                                   placeholder="Contoh: Gaji bulanan, Beli makan..."
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Nominal</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number"
                                       name="nominal"
                                       class="form-control"
                                       placeholder="0"
                                       min="1"
                                       step="1"
                                       required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-submit w-100">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Transaksi
                        </button>
                    </form>
                </div>
            </div>

            <!-- TABEL RIWAYAT TRANSAKSI -->
            <div class="col-lg-8">
                <div class="custom-card overflow-hidden h-100">
                    <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-primary fs-5"></i>
                            <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>
                        </div>
                        <span class="badge bg-light text-dark border">
                            <?= count($transaksi) ?> Data
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Jenis</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($transaksi) > 0) : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($transaksi as $data) : ?>
                                        <?php $isPemasukan = strtolower($data["jenis"]) === "pemasukan"; ?>
                                        <tr>
                                            <td class="text-muted fw-medium"><?= $no++ ?></td>
                                            <td>
                                                <?php if ($isPemasukan) : ?>
                                                    <span class="badge-soft-success">
                                                        <i class="bi bi-arrow-down-left me-1"></i> Pemasukan
                                                    </span>
                                                <?php else : ?>
                                                    <span class="badge-soft-danger">
                                                        <i class="bi bi-arrow-up-right me-1"></i> Pengeluaran
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="fw-medium text-dark">
                                                <?= htmlspecialchars($data["keterangan"]) ?>
                                            </td>
                                            <td class="text-end fw-bold <?= $isPemasukan ? 'text-success' : 'text-danger' ?>">
                                                <?= $isPemasukan ? '+' : '-' ?> Rp <?= number_format($data["nominal"], 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                                <p class="mb-0 fw-medium">Belum ada riwayat transaksi</p>
                                                <small>Silakan tambahkan transaksi baru melalui formulir di samping.</small>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS Bundle (untuk tombol tutup alert) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>