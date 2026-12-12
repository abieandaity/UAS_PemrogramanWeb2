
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

    <title>Sistem Keuangan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Sistem Informasi Keuangan
    </h2>

    <!-- OUTPUT PESAN -->
    <?php if (!empty($pesan)) : ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>


    <!-- RINGKASAN KEUANGAN -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Pemasukan</h5>
                    <h4>Rp <?= number_format($pemasukan, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Total Pengeluaran</h5>
                    <h4>Rp <?= number_format($pengeluaran, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Saldo Akhir</h5>
                    <h4>Rp <?= number_format($saldo, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>

    </div>


    <!-- FORM INPUT TRANSAKSI -->
    <div class="card mb-4">

        <div class="card-header bg-dark text-white">
            Input Transaksi
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Jenis Transaksi</label>

                    <select name="jenis" class="form-select" required>
                        <option value="">Pilih Jenis</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label class="form-label">Keterangan</label>

                    <input type="text"
                           name="keterangan"
                           class="form-control"
                           placeholder="Contoh: Gaji bulanan"
                           required>
                </div>


                <div class="mb-3">
                    <label class="form-label">Nominal (Rp)</label>

                    <input type="number"
                           name="nominal"
                           class="form-control"
                           placeholder="Masukkan nominal"
                           min="1"
                           step="1"
                           required>
                </div>


                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>

            </form>

        </div>
    </div>


    <!-- TABEL RIWAYAT TRANSAKSI -->
    <div class="card">

        <div class="card-header bg-dark text-white">
            Riwayat Transaksi
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($transaksi) > 0) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($transaksi as $data) : ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($data["jenis"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data["keterangan"]) ?>
                                </td>

                                <td>
                                    Rp <?= number_format($data["nominal"], 0, ',', '.') ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>
