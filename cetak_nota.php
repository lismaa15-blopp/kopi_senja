
<?php
include 'koneksi.php';
include 'auth.php';

cek_role(['Owner', 'Admin', 'Kasir']);

// Pastikan ID transaksi tersedia
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID Transaksi tidak ditemukan.");
}

$id_transaksi = intval($_GET['id']);

// Ambil data utama transaksi
$query_t = "SELECT * FROM transaksi WHERE id = '$id_transaksi'";
$result_t = mysqli_query($koneksi, $query_t);
$data_t = mysqli_fetch_assoc($result_t);

if (!$data_t) {
    die("Data transaksi tidak ditemukan.");
}

// Ambil detail menu yang dibeli
$query_d = "SELECT detail_transaksi.*, menus.nama_menu
            FROM detail_transaksi
            JOIN menus ON detail_transaksi.menu_id = menus.id
            WHERE detail_transaksi.transaksi_id = '$id_transaksi'";

$result_d = mysqli_query($koneksi, $query_d);

if (!$result_d) {
    die("Gagal mengambil detail transaksi: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Nota - <?= htmlspecialchars($data_t['kode_transaksi']); ?></title>

    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            width: 250px;
            margin: 0 auto;
            padding: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .btn-kembali {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 8px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-family: Arial, sans-serif;
        }

        @media print {
            .btn-kembali {
                display: none;
            }

            body {
                width: 100%;
                padding: 0;
                margin: 0;
            }
        }
    </style>
</head>

<body onload="window.print();">

    <div class="text-center">
        <strong>KOPI SENJA</strong><br>
        Terima kasih sudah berkunjung<br>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td>No. Nota</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['kode_transaksi']); ?></td>
        </tr>

        <tr>
            <td>Pelanggan</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['nama_pelanggan']); ?></td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>
                <?= date('d-m-Y H:i', strtotime($data_t['tanggal_transaksi'])); ?>
            </td>
        </tr>

        <tr>
            <td>Petugas</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['nama_petugas'] ?? '-'); ?></td>
        </tr>

        <tr>
            <td>Role</td>
            <td>:</td>
            <td><?= htmlspecialchars($data_t['role_petugas'] ?? '-'); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <?php while ($item = mysqli_fetch_assoc($result_d)) { ?>

        <tr>
            <td colspan="3">
                <?= htmlspecialchars($item['nama_menu']); ?>
            </td>
        </tr>

        <tr>
            <td>
                <?= $item['jumlah']; ?> x Rp
                <?= number_format($item['harga_satuan'], 0, ',', '.'); ?>
            </td>

            <td class="text-right" colspan="2">
                Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?>
            </td>
        </tr>

        <?php } ?>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td><strong>TOTAL BELANJA</strong></td>
            <td class="text-right">
                <strong>
                    Rp <?= number_format($data_t['total_bayar'], 0, ',', '.'); ?>
                </strong>
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center" style="margin-top: 15px;">
        Terima Kasih<br>
        Sudah Berkunjung ke Kopi Senja<br>
        -- Selamat Menikmati --
    </div>

    <a href="transaksi.php" class="btn-kembali">
        Kembali ke Transaksi
    </a>

</body>
</html>
