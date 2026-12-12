
<?php
include 'koneksi.php';
include 'auth.php';
cek_role(['Owner', 'Admin']);

if (isset($_POST['simpan'])) {
    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $folder = 'foto_menu/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_foto = time() . '_' . basename($_FILES['foto']['name']);
        $tujuan = $folder . $nama_foto;

        $jenis = strtolower(pathinfo($nama_foto, PATHINFO_EXTENSION));

        if (in_array($jenis, ['jpg', 'jpeg', 'png', 'webp'])) {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
                $foto = $nama_foto;
            }
        }
    }

    $query = mysqli_query($koneksi, "INSERT INTO menus (nama_menu, kategori, harga, stok, foto)
        VALUES ('$nama_menu', '$kategori', '$harga', '$stok', '$foto')");

    if ($query) {
        echo "<script>alert('Menu berhasil ditambahkan'); window.location='menu.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan menu');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
</head>
<body>

<h2>Tambah Menu</h2>

<form method="POST" enctype="multipart/form-data">

    Nama Menu<br>
    <input type="text" name="nama_menu" required>
    <br><br>

    Kategori<br>
    <select name="kategori" required>
        <option value="">Pilih Kategori</option>
        <option value="Kopi">Kopi</option>
        <option value="Non-Kopi">Non-Kopi</option>
        <option value="Makanan">Makanan</option>
    </select>
    <br><br>

    Harga<br>
    <input type="number" name="harga" required>
    <br><br>

    Stok<br>
    <input type="number" name="stok" required>
    <br><br>

    Foto Menu<br>
    <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
    <br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="menu.php">Kembali</a>

</form>

</body>
</html>
