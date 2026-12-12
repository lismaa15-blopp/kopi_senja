
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login
function cek_login() {

    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }

}

// Memeriksa hak akses berdasarkan role
function cek_role($roles) {

    cek_login();

    if (!in_array($_SESSION['role'], $roles)) {
        echo "<script>
            alert('Anda tidak memiliki hak akses!');
            window.location='index.php';
        </script>";
        exit;
    }

}

?>
