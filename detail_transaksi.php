
<?php
include 'koneksi.php';
include 'auth.php';

cek_login();

$id = (int) $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id = $id");
$transaksi = mysqli_fetch_assoc($query);

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}

$detail = mysqli_query($koneksi, "
    SELECT detail_transaksi.*, menus.nama_menu
    FROM detail_transaksi
    JOIN menus ON detail_transaksi.menu_id = menus.id
    WHERE detail_transaksi.transaksi_id = $id
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Detail Transaksi</h2>

<p>Kode Transaksi: <?php echo htmlspecialchars($transaksi['kode_transaksi']); ?></p>
<p>Nama Pelanggan: <?php echo htmlspecialchars($transaksi['nama_pelanggan']); ?></p>
<p>Tanggal: <?php echo $transaksi['tanggal_transaksi']; ?></p>

<table>
    <tr>
        <th>No</th>
        <th>Nama Menu</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($detail)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($data['nama_menu']); ?></td>
        <td>Rp <?php echo number_format($data['harga_satuan'], 0, ',', '.'); ?></td>
        <td><?php echo $data['jumlah']; ?></td>
        <td>Rp <?php echo number_format($data['subtotal'], 0, ',', '.'); ?></td>
    </tr>
    <?php } ?>
</table>

<h3>Total Bayar: Rp <?php echo number_format($transaksi['total_bayar'], 0, ',', '.'); ?></h3>

<a href="cetak_nota.php?id=<?php echo $id; ?>">Cetak Nota</a> |
<a href="riwayat.php">Kembali</a>

</body>
</html>
