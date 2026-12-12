
<?php
include 'koneksi.php';
include 'auth.php';

// Hanya Owner yang boleh membuka halaman ini
cek_role(['Owner']);

// Mengambil semua data pengguna
$query = mysqli_query($koneksi, "
    SELECT * FROM users
    ORDER BY id_user ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengguna</title>
</head>
<body>

<h2>Data Pengguna Kopi Senja</h2>

<p>
    Login sebagai: <?= htmlspecialchars($_SESSION['nama']); ?>
    (<?= htmlspecialchars($_SESSION['role']); ?>)
</p>

<a href="index.php">Home</a> |
<a href="buat_akun.php">Tambah Akun</a> |
<a href="logout.php">Logout</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No.</th>
        <th>Nama</th>
        <th>Username</th>
        <th>Role</th>
        <th>Tanggal Dibuat</th>
    </tr>

    <?php
    $no = 1;

    if (mysqli_num_rows($query) > 0) {
        while ($data = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data['nama']); ?></td>
        <td><?= htmlspecialchars($data['username']); ?></td>
        <td><?= htmlspecialchars($data['role']); ?></td>
        <td><?= htmlspecialchars($data['tanggal_dibuat']); ?></td>
    </tr>

    <?php
        }
    } else {
    ?>

    <tr>
        <td colspan="5">Belum ada pengguna.</td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
