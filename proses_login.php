
<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "
        SELECT * FROM users
        WHERE username = '$username'
    ");

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        if (password_verify($password, $data['password'])) {

            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            header("Location: index.php");
            exit;

        } else {
            echo "<script>
                alert('Password salah!');
                window.location='login.php';
            </script>";
        }

    } else {
        echo "<script>
            alert('Username tidak ditemukan!');
            window.location='login.php';
        </script>";
    }

} else {
    header("Location: login.php");
    exit;
}
?>
