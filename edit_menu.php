
<?php
include 'koneksi.php';
include 'auth.php';
cek_role(['Owner', 'Admin']);

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM menus WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Foto lama tetap digunakan
    $foto = $data['foto'];

    // Jika memilih foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $folder = 'foto_menu/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_foto = time() . '_' . basename($_FILES['foto']['name']);
        $jenis = strtolower(pathinfo($nama_foto, PATHINFO_EXTENSION));

        if (in_array($jenis, ['jpg', 'jpeg', 'png', 'webp'])) {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $nama_foto)) {
                $foto = $nama_foto;
            }
        }
    }

    $query = mysqli_query($koneksi, "UPDATE menus SET
        nama_menu='$nama_menu',
        kategori='$kategori',
        harga='$harga',
        stok='$stok',
        foto='$foto'
        WHERE id='$id'");

    if ($query) {
        echo "<script>alert('Menu berhasil diupdate'); window.location='menu.php';</script>";
        exit;
    } else {
        echo "Gagal mengupdate menu: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
</head>
<body>

<h2>Edit Menu</h2>

<form method="POST" enctype="multipart/form-data">

    Nama Menu<br>
    <input type="text" name="nama_menu" value="<?php echo $data['nama_menu']; ?>" required>
    <br><br>

    Kategori<br>
    <select name="kategori" required>
        <option value="Kopi" <?php if($data['kategori']=="Kopi") echo "selected"; ?>>Kopi</option>
        <option value="Non-Kopi" <?php if($data['kategori']=="Non-Kopi") echo "selected"; ?>>Non-Kopi</option>
        <option value="Makanan" <?php if($data['kategori']=="Makanan") echo "selected"; ?>>Makanan</option>
    </select>
    <br><br>

    Harga<br>
    <input type="number" name="harga" value="<?php echo $data['harga']; ?>" required>
    <br><br>

    Stok<br>
    <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required>
    <br><br>

    Foto Menu<br>
    <?php if (!empty($data['foto'])) { ?>
        <img src="foto_menu/<?php echo $data['foto']; ?>" width="100">
        <br>
    <?php } ?>
    <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
    <br><br>

    <button type="submit" name="update">Update</button>
    <a href="menu.php">Kembali</a>

</form>

</body>
</html>
