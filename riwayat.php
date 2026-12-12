
<?php
include 'koneksi.php';
include 'auth.php';

cek_login();

$query = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .menu-laporan { margin: 18px 0 30px; max-width: 900px; }
        .daftar-menu { display: flex; flex-wrap: wrap; gap: 25px; align-items: center; border-bottom: 1px solid #ddd; }
        .menu-laporan a { display: inline-block; padding: 14px 2px; color: #555; text-decoration: none; font-size: 14px; border-bottom: 3px solid transparent; margin-bottom: -1px; }
        .menu-laporan a:hover { color: #2868c7; border-bottom: 3px solid #4285e8; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { padding: 10px; text-align: left; }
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
<h2>Riwayat Transaksi</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>No.</th>
        <th>Kode Transaksi</th>
        <th>Nama Pelanggan</th>
        <th>Total Bayar</th>
        <th>Tanggal Transaksi</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['kode_transaksi']); ?></td>
        <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
        <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
        <td><?= date('d-m-Y H:i', strtotime($row['tanggal_transaksi'])); ?></td>
        <td>
            <a href="detail_transaksi.php?id=<?= $row['id']; ?>">Detail</a> |
            <a href="cetak_nota.php?id=<?= $row['id']; ?>">Cetak Nota</a>
        </td>
    </tr>
    <?php
        }
    } else {
    ?>
    <tr><td colspan="6" align="center">Belum ada transaksi.</td></tr>
    <?php } ?>
</table>

</body>
</html>
