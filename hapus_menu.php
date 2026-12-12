
<?php
include 'koneksi.php';
include 'auth.php';
cek_role(['Owner', 'Admin']);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = mysqli_query($koneksi, "DELETE FROM menus WHERE id = $id");

if ($query) {
    echo "<script>alert('Data menu berhasil dihapus');window.location='menu.php';</script>";
} else {
    echo "<script>alert('Menu tidak dapat dihapus karena sudah digunakan dalam transaksi');window.location='menu.php';</script>";
}
?>
