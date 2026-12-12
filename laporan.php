
<?php
include 'koneksi.php';
include 'auth.php';

cek_role(['Owner', 'Admin']);

$tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : date('Y-m-01');
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : date('Y-m-d');

$awal = mysqli_real_escape_string($koneksi, $tanggal_awal);
$akhir = mysqli_real_escape_string($koneksi, $tanggal_akhir);

$query = mysqli_query($koneksi, "
    SELECT * FROM transaksi
    WHERE DATE(tanggal_transaksi) BETWEEN '$awal' AND '$akhir'
    ORDER BY tanggal_transaksi DESC
");

$ringkasan = mysqli_query($koneksi, "
    SELECT COUNT(*) AS jumlah_transaksi,
    COALESCE(SUM(total_bayar), 0) AS total_pendapatan
    FROM transaksi
    WHERE DATE(tanggal_transaksi) BETWEEN '$awal' AND '$akhir'
");

$dataRingkasan = mysqli_fetch_assoc($ringkasan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }

        .menu-laporan {
            margin: 18px 0 30px;
            padding: 0;
            max-width: 900px;
        }

        .daftar-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .menu-laporan a {
            display: inline-block;
            padding: 14px 2px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 3px solid transparent;
            margin-bottom: -1px;
        }

        .menu-laporan a:hover {
            border-bottom: 3px solid #ddd;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 900px;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        form {
            margin-bottom: 20px;
        }

        input, button {
            padding: 6px;
            margin-top: 5px;
        }

        @media print {
            .menu-laporan,
            form,
            .tombol-cetak {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="menu-laporan">
        <div class="daftar-menu">
            <a href="index.php">Home</a>
            <a href="menu.php">Data Menu</a>
            <a href="transaksi.php">Transaksi</a>
            <a href="riwayat.php">Riwayat Transaksi</a>
            <a href="laporan.php">Laporan</a>
        </div>
    </div>

    <h1>LISMAWATI - 2024804046</h1>

    <h2>Laporan Penjualan</h2>

    <form method="GET">
        <label>Tanggal Awal:</label><br>
        <input type="date" name="tanggal_awal"
            value="<?= htmlspecialchars($tanggal_awal); ?>" required>

        <br>

        <label>Tanggal Akhir:</label><br>
        <input type="date" name="tanggal_akhir"
            value="<?= htmlspecialchars($tanggal_akhir); ?>" required>

        <br><br>

        <button type="submit">Tampilkan Laporan</button>
    </form>

    <p>Jumlah Transaksi: <?= $dataRingkasan['jumlah_transaksi']; ?></p>

    <p>
        Total Pendapatan:
        Rp <?= number_format($dataRingkasan['total_pendapatan'], 0, ',', '.'); ?>
    </p>

    <table border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Total Bayar</th>
            <th>Tanggal</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($data['kode_transaksi']); ?></td>
            <td><?= htmlspecialchars($data['nama_pelanggan']); ?></td>
            <td>Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></td>
            <td><?= $data['tanggal_transaksi']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>

    <button class="tombol-cetak" onclick="window.print()">
        Cetak Laporan
    </button>

</body>
</html>
