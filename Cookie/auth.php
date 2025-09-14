<?php
session_start();
require_once 'function.php';
// kalau belum ada session, coba cek cookie
if (!isset($_SESSION['login']) && isset($_COOKIE['id']) && isset($_COOKIE['key'])) {
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    $result = mysqli_query($conn, "SELECT username FROM user WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // validasi cookie → kalau cocok, bikin session
    if ($row && $key === hash('sha256', $row['username'])) {
        $_SESSION['login'] = $id;
    }
}

// kalau tetap belum login → balikin ke login.php
if (!isset($_SESSION['login'])) {
    echo "<script>
    alert('Sesi anda berakhir Silahkan login dulu');
    window.location.href ='login.php';
    </script>";
    exit;
}