<?php
session_start();
require 'function.php';

if (isset($_POST["login"])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    
    $result = get_user_by_username($username)->fetch_assoc();

    if ($result) {
        // cek apakah password cocok
        if (password_verify($password, $result['password'])) {
            $_SESSION['login'] = $result['id'];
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
        <ul style="list-style: none; margin-top: 3px;">
            <li>
                <label for="username">Username :</label>
                <input type="text" name="username" id="username">
            </li>
            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password">
            </li>
            <li>
            <button type="submit" name="login">Login</button>
            </li>
        </ul>
    </form>
</body>
</html>