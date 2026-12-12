
<?php
session_start();
include 'koneksi.php';

// Memeriksa jumlah akun
$query_user = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users");
$data_user = mysqli_fetch_assoc($query_user);

$total_user = $data_user['total'];

// Jika akun sudah ada, hanya Owner yang boleh membuat akun
if ($total_user > 0) {
    if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'Owner') {
        echo "<script>
            alert('Hanya Owner yang boleh membuat akun!');
            window.location='login.php';
        </script>";
        exit;
    }
}

// Menentukan role akun
$role_awal = ($total_user == 0) ? 'Owner' : '';

if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($total_user == 0) {
        $role = 'Owner';
    } else {
        $role = $_POST['role'];
    }

    $cek_username = mysqli_query($koneksi, "
        SELECT * FROM users WHERE username='$username'
    ");

    if (mysqli_num_rows($cek_username) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {

        $query = mysqli_query($koneksi, "
            INSERT INTO users (nama, username, password, role)
            VALUES ('$nama', '$username', '$password', '$role')
        ");

        if ($query) {
            echo "<script>
                alert('Akun berhasil dibuat!');
                window.location='login.php';
            </script>";
            exit;
        } else {
            echo "<script>alert('Gagal membuat akun!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Akun</title>
</head>
<body>

<h2>Buat Akun Kopi Senja</h2>

<form method="POST">

    Nama Lengkap<br>
    <input type="text" name="nama" required>
    <br><br>

    Username<br>
    <input type="text" name="username" required>
    <br><br>

    Password<br>
    <input type="password" name="password" required>
    <br><br>

    <?php if ($total_user == 0) { ?>

        <p>Role: Owner (Akun pertama)</p>

    <?php } else { ?>

        Role<br>
        <select name="role" required>
            <option value="">Pilih Role</option>
            <option value="Admin">Admin</option>
            <option value="Kasir">Kasir</option>
        </select>
        <br><br>

    <?php } ?>

    <button type="submit" name="simpan">Simpan Akun</button>

    <?php if ($total_user > 0) { ?>
        <a href="users.php">Kembali</a>
    <?php } ?>

</form>

</body>
</html>
