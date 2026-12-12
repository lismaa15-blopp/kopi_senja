
<?php
session_start();

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Kopi Senja</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .kotak-login {
            width: 300px;
            padding: 25px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: white;
        }

        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 9px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 9px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="kotak-login">

    <h2>LOGIN KOPI SENJA</h2>

    <form action="proses_login.php" method="POST">

        Username<br>
        <input type="text" name="username" required>
        <br><br>

        Password<br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit" name="login">Login</button>

    </form>

</div>

</body>
</html>
