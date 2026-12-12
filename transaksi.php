
<?php
include 'koneksi.php';
include 'auth.php';
cek_role(['Owner', 'Admin', 'Kasir']);

$query_menu = mysqli_query($koneksi, "SELECT * FROM menus WHERE stok > 0 ORDER BY nama_menu");

$tanggal = date('Ymd');
$query_nomor = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total FROM transaksi
    WHERE kode_transaksi LIKE 'INV-$tanggal-%'
");
$data_nomor = mysqli_fetch_assoc($query_nomor);

$nomor = (int)$data_nomor['total'] + 1;
$kode = 'INV-' . $tanggal . '-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kopi Senja</title>

    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .menu-laporan { margin: 18px 0 30px; padding: 0; max-width: 900px; }
        .daftar-menu { display: flex; flex-wrap: wrap; gap: 25px; align-items: center; border-bottom: 1px solid #ddd; }
        .menu-laporan a { display: inline-block; padding: 14px 2px; color: #555; text-decoration: none; font-size: 14px; border-bottom: 3px solid transparent; margin-bottom: -1px; }
        .menu-laporan a:hover { color: #2868c7; border-bottom: 3px solid #4285e8; }
        h2 { margin-top: 0; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { padding: 10px; text-align: left; }
        input, select { padding: 6px; margin: 5px 0; }
        button { padding: 7px 12px; cursor: pointer; }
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
<h2>Transaksi Penjualan</h2>

<form action="proses_transaksi.php" method="POST">

    <p>Kode Transaksi</p>
    <input type="text" name="kode_transaksi" value="<?= $kode; ?>" readonly>

    <p>Nama Pelanggan</p>
    <input type="text" name="nama_pelanggan" required>

    <h3>Daftar Pembelian</h3>

    <table border="1" cellpadding="8" id="tabelMenu">
        <tr>
            <th>Nama Menu</th>
            <th>Harga Satuan</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        <tr>
            <td>
                <select name="menu_id[]" onchange="hitung(this)" required>
                    <option value="">Pilih Menu</option>
                    <?php while ($menu = mysqli_fetch_assoc($query_menu)) { ?>
                    <option value="<?= $menu['id']; ?>"
                        data-harga="<?= $menu['harga']; ?>"
                        data-stok="<?= $menu['stok']; ?>">
                        <?= htmlspecialchars($menu['nama_menu']); ?>
                    </option>
                    <?php } ?>
                </select>
            </td>
            <td><input type="text" class="harga_tampil" readonly></td>
            <td><input type="number" name="jumlah[]" min="1" value="1" onchange="hitungJumlah(this)" required></td>
            <td><input type="text" class="subtotal_tampil" readonly></td>
            <td><button type="button" onclick="hapusBaris(this)">Hapus</button></td>
        </tr>
    </table>

    <p><button type="button" onclick="tambahBaris()">Tambah Menu</button></p>

    <h3>Total Bayar: Rp <span id="total">0</span></h3>

    <button type="submit">Simpan dan Cetak Transaksi</button>
</form>

<script>
function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}

function hitung(select) {
    let baris = select.closest('tr');
    let pilihan = select.options[select.selectedIndex];
    let harga = Number(pilihan.dataset.harga || 0);
    let stok = Number(pilihan.dataset.stok || 0);
    let jumlah = baris.querySelector('[name="jumlah[]"]');

    baris.querySelector('.harga_tampil').value = harga ? formatRupiah(harga) : '';
    jumlah.max = stok;

    if (Number(jumlah.value) > stok) jumlah.value = stok;

    hitungJumlah(jumlah);
}

function hitungJumlah(input) {
    let baris = input.closest('tr');
    let select = baris.querySelector('[name="menu_id[]"]');
    let pilihan = select.options[select.selectedIndex];
    let harga = Number(pilihan.dataset.harga || 0);
    let jumlah = Number(input.value || 0);
    let stok = Number(pilihan.dataset.stok || 0);

    if (jumlah > stok && stok > 0) {
        jumlah = stok;
        input.value = stok;
        alert('Jumlah melebihi stok yang tersedia');
    }

    let subtotal = harga * jumlah;
    baris.querySelector('.subtotal_tampil').value = subtotal ? formatRupiah(subtotal) : '';
    hitungTotal();
}

function hitungTotal() {
    let total = 0;

    document.querySelectorAll('#tabelMenu tr').forEach(function(baris, index) {
        if (index > 0) {
            let select = baris.querySelector('[name="menu_id[]"]');
            if (select) {
                let pilihan = select.options[select.selectedIndex];
                let harga = Number(pilihan.dataset.harga || 0);
                let jumlah = Number(baris.querySelector('[name="jumlah[]"]').value || 0);
                total += harga * jumlah;
            }
        }
    });

    document.getElementById('total').innerText = formatRupiah(total);
}

function tambahBaris() {
    let tabel = document.getElementById('tabelMenu');
    let baris = tabel.rows[1].cloneNode(true);

    baris.querySelector('select').selectedIndex = 0;
    baris.querySelector('.harga_tampil').value = '';
    baris.querySelector('.subtotal_tampil').value = '';
    baris.querySelector('[name="jumlah[]"]').value = 1;
    baris.querySelector('[name="jumlah[]"]').removeAttribute('max');

    tabel.appendChild(baris);
    hitungTotal();
}

function hapusBaris(button) {
    let tabel = document.getElementById('tabelMenu');

    if (tabel.rows.length > 2) {
        button.closest('tr').remove();
        hitungTotal();
    } else {
        alert('Minimal harus ada satu menu');
    }
}
</script>

</body>
</html>
