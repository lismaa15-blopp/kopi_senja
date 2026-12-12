
<?php
include 'koneksi.php';
include 'auth.php';

cek_login();

// Menghitung total menu
$query_menu = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM menus");
$data_menu = mysqli_fetch_assoc($query_menu);

// Menghitung total transaksi
$query_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi");
$data_transaksi = mysqli_fetch_assoc($query_transaksi);

// Menghitung total pendapatan
$query_pendapatan = mysqli_query($koneksi, "SELECT SUM(total_bayar) AS total FROM transaksi");
$data_pendapatan = mysqli_fetch_assoc($query_pendapatan);

// Mengambil 5 transaksi terbaru
$query_terbaru = mysqli_query($koneksi, "
    SELECT * FROM transaksi
    ORDER BY tanggal_transaksi DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kopi Senja</title>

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
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        .ringkasan {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .kotak {
            border: 1px solid #ddd;
            padding: 15px;
            width: 220px;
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

<h2>Dashboard Kedai Kopi Senja</h2>

<div class="ringkasan">

    <div class="kotak">
        <h3>Total Menu</h3>
        <h2><?= $data_menu['total']; ?></h2>
    </div>

    <div class="kotak">
        <h3>Total Transaksi</h3>
        <h2><?= $data_transaksi['total']; ?></h2>
    </div>

    <div class="kotak">
        <h3>Total Pendapatan</h3>
        <h2>Rp <?= number_format($data_pendapatan['total'] ?? 0, 0, ',', '.'); ?></h2>
    </div>

</div>

<h3>5 Transaksi Terbaru</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Kode Transaksi</th>
        <th>Nama Pelanggan</th>
        <th>Total Bayar</th>
        <th>Tanggal Transaksi</th>
    </tr>

    <?php if (mysqli_num_rows($query_terbaru) > 0) { ?>

        <?php while ($data = mysqli_fetch_assoc($query_terbaru)) { ?>
        <tr>
            <td><?= htmlspecialchars($data['kode_transaksi']); ?></td>
            <td><?= htmlspecialchars($data['nama_pelanggan']); ?></td>
            <td>Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></td>
            <td><?= htmlspecialchars($data['tanggal_transaksi']); ?></td>
        </tr>
        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="4">Belum ada transaksi</td>
        </tr>

    <?php } ?>
</table>

</body>
</html>
