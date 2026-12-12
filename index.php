<?php

session_start();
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
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Keuangan</title>

    <!-- Terapkan tema tersimpan lebih awal agar tidak berkedip -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('keuangan-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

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
            --bg-header: #ffffff;
            --bg-card: #ffffff;
            --border-subtle: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --table-head-bg: #f8fafc;
            --table-hover-bg: #f8fafc;
            --input-group-bg: #f8fafc;
            --card-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
            --card-shadow-hover: 0 12px 28px -6px rgba(15, 23, 42, 0.1);
            --card-radius: 16px;
            --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
        }

        [data-bs-theme="dark"] {
            --bg-body: #0b1120;
            --bg-header: #111827;
            --bg-card: #111827;
            --border-subtle: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --table-head-bg: #0f172a;
            --table-hover-bg: rgba(30, 41, 59, 0.55);
            --input-group-bg: #1e293b;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.35);
            --card-shadow-hover: 0 16px 32px -6px rgba(0, 0, 0, 0.55);
        }

        /* Keyframes Animasi */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rowPopIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes spinOnce {
            from {
                transform: rotate(-90deg) scale(0.8);
                opacity: 0.4;
            }
            to {
                transform: rotate(0deg) scale(1);
                opacity: 1;
            }
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            padding-bottom: 3rem;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .anim-enter {
            animation: fadeSlideUp 0.55s var(--ease-smooth) both;
        }

        .anim-delay-1 { animation-delay: 0.06s; }
        .anim-delay-2 { animation-delay: 0.12s; }
        .anim-delay-3 { animation-delay: 0.18s; }
        .anim-delay-4 { animation-delay: 0.24s; }

        .icon-spin {
            display: inline-block;
            animation: spinOnce 0.35s var(--ease-smooth);
        }

        /* Navbar / Header */
        .app-header {
            background: var(--bg-header);
            border-bottom: 1px solid var(--border-subtle);
            padding: 1.25rem 0;
            margin-bottom: 2rem;
            transition: background-color 0.25s ease, border-color 0.25s ease;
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
            transition: transform 0.3s var(--ease-smooth);
        }

        .brand-icon:hover {
            transform: rotate(-6deg) scale(1.05);
        }

        .btn-theme-toggle {
            border-radius: 10px;
            border: 1px solid var(--border-subtle);
            background-color: var(--bg-card);
            color: var(--text-main);
            padding: 0.5rem 0.85rem;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s var(--ease-smooth);
        }

        .btn-theme-toggle:hover {
            border-color: #3b82f6;
            color: #3b82f6;
            transform: translateY(-1px);
        }

        .btn-theme-toggle:active {
            transform: scale(0.97);
        }

        /* Cards */
        .custom-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--card-radius);
            box-shadow: var(--card-shadow);
            transition: transform 0.28s var(--ease-smooth), box-shadow 0.28s var(--ease-smooth), background-color 0.25s ease, border-color 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-shadow-hover);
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
            transition: transform 0.3s var(--ease-smooth);
        }

        .stat-card:hover .icon-box {
            transform: scale(1.08);
        }

        .icon-income {
            background-color: rgba(22, 163, 74, 0.15);
            color: #22c55e;
        }

        .icon-expense {
            background-color: rgba(220, 38, 38, 0.15);
            color: #f87171;
        }

        /* Card Saldo Utama dengan Gradasi Modern */
        .card-saldo {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            border: 1px solid rgba(56, 189, 248, 0.2);
        }

        .card-saldo .icon-box {
            background: rgba(255, 255, 255, 0.12);
            color: #38bdf8;
        }

        /* Form Styling */
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-main);
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--border-subtle);
            padding: 0.65rem 0.95rem;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.25s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background-color: var(--input-group-bg);
            border-color: var(--border-subtle);
            color: var(--text-muted);
            font-weight: 600;
            transition: background-color 0.25s ease, border-color 0.25s ease;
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
            transition: transform 0.2s var(--ease-smooth), box-shadow 0.2s var(--ease-smooth), filter 0.2s ease;
        }

        .btn-submit:hover {
            filter: brightness(1.06);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3);
        }

        .btn-submit:active {
            transform: scale(0.98) translateY(0);
        }

        /* Table Styling */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead th {
            background-color: var(--table-head-bg);
            color: var(--text-muted);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-subtle);
            padding: 1rem 1.25rem;
        }

        .table-custom tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-subtle);
            font-size: 0.925rem;
        }

        .table-custom tbody tr {
            animation: rowPopIn 0.4s var(--ease-smooth) both;
            animation-delay: calc(var(--row-index, 0) * 0.04s);
            transition: background-color 0.18s ease;
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }

        .table-custom tbody tr:hover {
            background-color: var(--table-hover-bg);
        }

        /* Soft Badges */
        .badge-soft-success {
            background-color: rgba(22, 163, 74, 0.15);
            color: #16a34a;
            font-weight: 600;
            padding: 0.45em 0.8em;
            border-radius: 8px;
        }

        .badge-soft-danger {
            background-color: rgba(220, 38, 38, 0.15);
            color: #dc2626;
            font-weight: 600;
            padding: 0.45em 0.8em;
            border-radius: 8px;
        }

        [data-bs-theme="dark"] .badge-soft-success {
            color: #4ade80;
        }

        [data-bs-theme="dark"] .badge-soft-danger {
            color: #f87171;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- TOP HEADER -->
    <header class="app-header">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="brand-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Sistem Informasi Keuangan</h5>
                        <small class="text-body-secondary">Catat dan pantau arus kas secara real-time</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-body-secondary text-body-secondary border px-3 py-2 rounded-pill d-none d-md-inline-block">
                        <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
                    </span>
                    <button type="button" id="themeToggle" class="btn-theme-toggle" aria-label="Ganti tema gelap atau terang">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                        <span class="ms-1 d-none d-sm-inline" id="themeLabel">Mode Gelap</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="container">

        <!-- OUTPUT PESAN / NOTIFIKASI -->
        <?php if (!empty($pesan)) : ?>
            <div class="alert alert-primary alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center anim-enter" role="alert">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($pesan) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- RINGKASAN KEUANGAN -->
        <div class="row g-4 mb-4">

            <!-- Pemasukan -->
            <div class="col-md-4 anim-enter anim-delay-1">
                <div class="custom-card stat-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-body-secondary fw-semibold small text-uppercase">Total Pemasukan</span>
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
            <div class="col-md-4 anim-enter anim-delay-2">
                <div class="custom-card stat-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-body-secondary fw-semibold small text-uppercase">Total Pengeluaran</span>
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
            <div class="col-md-4 anim-enter anim-delay-3">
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
            <div class="col-lg-4 anim-enter anim-delay-3">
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
            <div class="col-lg-8 anim-enter anim-delay-4">
                <div class="custom-card overflow-hidden h-100">
                    <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-primary fs-5"></i>
                            <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>
                        </div>
                        <span class="badge bg-body-secondary text-body border">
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
                                    <?php foreach ($transaksi as $index => $data) : ?>
                                        <?php $isPemasukan = strtolower($data["jenis"]) === "pemasukan"; ?>
                                        <tr style="--row-index: <?= min($index, 12) ?>;">
                                            <td class="text-body-secondary fw-medium"><?= $no++ ?></td>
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
                                            <td class="fw-medium">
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
                                            <div class="text-body-secondary">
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

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Toggle Tema Gelap / Terang + Animasi Ikon -->
    <script>
        (function() {
            const htmlEl = document.documentElement;
            const toggleBtn = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const themeLabel = document.getElementById('themeLabel');

            function updateButton(theme, animate = false) {
                if (theme === 'dark') {
                    themeIcon.className = 'bi bi-sun-fill text-warning';
                    themeLabel.textContent = 'Mode Terang';
                } else {
                    themeIcon.className = 'bi bi-moon-stars-fill';
                    themeLabel.textContent = 'Mode Gelap';
                }

                if (animate) {
                    themeIcon.classList.remove('icon-spin');
                    void themeIcon.offsetWidth;
                    themeIcon.classList.add('icon-spin');
                }
            }

            updateButton(htmlEl.getAttribute('data-bs-theme'), false);

            toggleBtn.addEventListener('click', function() {
                const current = htmlEl.getAttribute('data-bs-theme');
                const next = current === 'dark' ? 'light' : 'dark';
                htmlEl.setAttribute('data-bs-theme', next);
                localStorage.setItem('keuangan-theme', next);
                updateButton(next, true);
            });
        })();
    </script>
</body>

</html>