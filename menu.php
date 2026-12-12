
<?php
include 'koneksi.php';
include 'auth.php';

cek_login();

$query = mysqli_query($koneksi, "SELECT * FROM menus ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu Kedai Kopi Senja</title>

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
            background: transparent;
            border: none;
            border-radius: 0;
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
            color: #2868c7;
            border-bottom: 3px solid #4285e8;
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

        @media (max-width: 600px) {
            .daftar-menu {
                gap: 15px;
            }

            .menu-laporan a {
                font-size: 13px;
                padding: 12px 2px;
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

        <?php if ($_SESSION['role'] == 'Owner' || $_SESSION['role'] == 'Admin') { ?>
            <a href="laporan.php">Laporan</a>
        <?php } ?>

        <a href="logout.php">Logout</a>
    </div>
</div>

<h1>LISMAWATI - 2024804046</h1>

<h2>Data Menu Kedai Kopi Senja</h2>

<?php if ($_SESSION['role'] == 'Owner' || $_SESSION['role'] == 'Admin') { ?>
<p>
    <a href="tambah_menu.php">+ Tambah Menu</a>
</p>
<?php } ?>

<table border="1" cellpadding="8">
    <tr>
        <th>No.</th>
        <th>Nama Menu</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>

        <?php if ($_SESSION['role'] == 'Owner' || $_SESSION['role'] == 'Admin') { ?>
            <th>Aksi</th>
        <?php } ?>
    </tr>

    <?php
    $no = 1;

    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>

        <td>
            <?= htmlspecialchars($row['nama_menu']); ?>

            <br>

            <?php if (!empty($row['foto'])) { ?>
                <img src="foto_menu/<?= htmlspecialchars($row['foto']); ?>" width="80" height="80" style="object-fit: cover;">
            <?php } ?>
        </td>

        <td><?= htmlspecialchars($row['kategori']); ?></td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
        <td><?= $row['stok']; ?></td>

        <?php if ($_SESSION['role'] == 'Owner' || $_SESSION['role'] == 'Admin') { ?>
        <td>
            <a href="edit_menu.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="hapus_menu.php?id=<?= $row['id']; ?>"
               onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
        </td>
        <?php } ?>
    </tr>

    <?php
        }
    } else {
    ?>

    <tr>
        <td colspan="<?= ($_SESSION['role'] == 'Owner' || $_SESSION['role'] == 'Admin') ? '6' : '5'; ?>" align="center">Belum ada data menu.</td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
