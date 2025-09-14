<?php
session_start();
require 'function.php';

// kalau sudah login (via session), langsung ke index
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// cek cookie kalau session belum ada
if (!isset($_SESSION['login']) && isset($_COOKIE['id']) && isset($_COOKIE['key'])) {
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    $result = mysqli_query($conn, "SELECT username FROM user WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // validasi cookie
    if ($row && $key === hash('sha256', $row['username'])) {
        $_SESSION['login'] = $id;
        header("Location: index.php");
        exit;
    }
}




if (isset($_POST["login"])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    
    $result = get_user_by_username($username)->fetch_assoc();

    if ($result) {
        // cek apakah password cocok
        if (password_verify($password, $result['password'])) {
            // set session
            $_SESSION['login'] = $result['id'];

            // set cookie remember me
            if (isset($_POST['remember'])) {
                setcookie('id', $result['id'], time() + 60, '/');
                setcookie('key', hash('sha256', $result['username']), time() + 60, '/');

            }
            header("Location: index.php");
            exit;
        } else {
            echo "<script>
            alert('Password salah!');
            window.history.back();
            </script>";
            exit;
        }
    } else {
        echo "<script>
        alert('Username tidak ditemukan!');
        window.history.back();
        </script>";
        exit;
    } 
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        label {
            display: block;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        <ul style="list-style: none;">
            <li>
                <label for="username">Username :</label>
                <input type="text" name="username" id="username">
            </li>
            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password">
            </li>
            <li style="display: flex;">
                <label for="remember">Remember me</label>
                <input type="checkbox" name="remember" id="remember">
            </li>
            <li>
            <button type="submit" name="login">Login</button>
            </li>
        </ul>
    </form>
</body>
</html>