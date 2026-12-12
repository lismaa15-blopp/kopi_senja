
<?php
include 'koneksi.php';
include 'auth.php';

cek_role(['Owner', 'Admin', 'Kasir']);

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: transaksi.php");
    exit;
}

$kode = mysqli_real_escape_string($koneksi, $_POST['kode_transaksi']);
$pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
$nama_petugas = mysqli_real_escape_string($koneksi, $_SESSION['nama']);
$role_petugas = mysqli_real_escape_string($koneksi, $_SESSION['role']);

$menu_id = $_POST['menu_id'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];

if (empty($menu_id) || count($menu_id) != count($jumlah)) {
    echo "<script>alert('Data pembelian belum lengkap');window.location='transaksi.php';</script>";
    exit;
}

mysqli_begin_transaction($koneksi);

try {
    $daftar = [];
    $total = 0;

    foreach ($menu_id as $i => $id) {
        $id = (int)$id;
        $qty = (int)$jumlah[$i];

        if ($id <= 0 || $qty <= 0) {
            throw new Exception("Menu atau jumlah tidak valid");
        }

        if (!isset($daftar[$id])) $daftar[$id] = 0;
        $daftar[$id] += $qty;
    }

    $detail = [];

    foreach ($daftar as $id => $qty) {
        $query = mysqli_query($koneksi, "SELECT * FROM menus WHERE id=$id FOR UPDATE");
        $menu = mysqli_fetch_assoc($query);

        if (!$menu) throw new Exception("Menu tidak ditemukan");
        if ($qty > $menu['stok']) throw new Exception("Stok menu " . $menu['nama_menu'] . " tidak mencukupi");

        $subtotal = $menu['harga'] * $qty;
        $total += $subtotal;

        $detail[] = [
            'id' => $id,
            'harga' => $menu['harga'],
            'jumlah' => $qty,
            'subtotal' => $subtotal
        ];
    }

    mysqli_query($koneksi, "INSERT INTO transaksi
        (kode_transaksi, nama_pelanggan, total_bayar, nama_petugas, role_petugas)
        VALUES ('$kode', '$pelanggan', $total, '$nama_petugas', '$role_petugas')");

    $transaksi_id = mysqli_insert_id($koneksi);

    foreach ($detail as $item) {
        $id = $item['id'];
        $harga = $item['harga'];
        $qty = $item['jumlah'];
        $subtotal = $item['subtotal'];

        mysqli_query($koneksi, "INSERT INTO detail_transaksi
            (transaksi_id, menu_id, harga_satuan, jumlah, subtotal)
            VALUES ($transaksi_id, $id, $harga, $qty, $subtotal)");

        mysqli_query($koneksi, "UPDATE menus SET stok = stok - $qty WHERE id = $id");
    }

    mysqli_commit($koneksi);

    header("Location: cetak_nota.php?id=" . $transaksi_id);
    exit;

} catch (Throwable $e) {
    mysqli_rollback($koneksi);
    echo "<script>alert(" . json_encode($e->getMessage()) . ");window.location='transaksi.php';</script>";
    exit;
}
?>
