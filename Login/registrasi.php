<?php

require 'function.php';

if (isset($_POST["register"])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $password2 = htmlspecialchars($_POST['password2']);

    $username_sama = get_user_by_username($username)->fetch_assoc();

    if ($username === $username_sama['username']) {
        echo "<script>
        alert('username sudah terdaftar');
        window.history.back();
        </script>";
        exit;
    }

    if ($password !== $password2) {
        echo "<script>
        alert('password tidak sama!');
        window.history.back();
        </script>";
        exit;
        
    }

    if (add_user($username, $password,)) {
        echo "<script>
        alert('berhasil add user');
        </script>";
    } 
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registasi</title>
    <style>
        label {
            display: block;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        <ul>
           <li>
            <label for="username">Username :</label>
            <input type="text" name="username" id="username">
           </li>
           <li>
            <label for="password">Password :</label>
            <input type="password" name="password" id="password">
           </li>
           <li>
            <label for="password2">Konfirmasi Password :</label>
            <input type="password" name="password2" id="password2">
           </li>
           <button type="submit" name="register">Registrasi</button>
        </ul>
    </form>
</body>
</html>