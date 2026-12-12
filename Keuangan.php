
<?php

class Keuangan {

    // PROPERTY (Encapsulation)
    private $transaksi = [];

    // METHOD 1: Menambahkan transaksi
    public function tambahTransaksi($jenis, $keterangan, $nominal) {

        // LOGIKA VALIDASI 1: Validasi nominal
        if (!is_numeric($nominal) || $nominal <= 0) {
            return "Nominal harus berupa angka dan lebih dari 0!";
        }

        // LOGIKA VALIDASI 2: Validasi jenis transaksi
        switch ($jenis) {
            case "pemasukan":
                $jenis = "pemasukan";
                break;

            case "pengeluaran":
                $jenis = "pengeluaran";
                break;

            default:
                return "Jenis transaksi tidak valid!";
        }

        // LOGIKA VALIDASI 3: Validasi keterangan
        if (empty(trim($keterangan))) {
            return "Keterangan tidak boleh kosong!";
        }

        // PROSES PENYIMPANAN DATA
        $this->transaksi[] = [
            "jenis" => $jenis,
            "keterangan" => $keterangan,
            "nominal" => $nominal
        ];

        return "Transaksi berhasil ditambahkan!";
    }


    // METHOD 2: Menghitung total pemasukan dan pengeluaran
    public function hitungTotal($jenis) {

        $total = 0;

        // PERULANGAN FOREACH
        foreach ($this->transaksi as $data) {

            if ($data["jenis"] == $jenis) {
                $total += $data["nominal"];
            }

        }

        return $total;
    }


    // METHOD 3: Menghitung saldo akhir
    public function hitungSaldo() {

        $pemasukan = $this->hitungTotal("pemasukan");
        $pengeluaran = $this->hitungTotal("pengeluaran");

        return $pemasukan - $pengeluaran;
    }


    // METHOD 4: Menampilkan seluruh transaksi
    public function tampilkanTransaksi() {

        return $this->transaksi;
    }

}
?>
