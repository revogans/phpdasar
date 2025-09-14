<?php
session_start();
require_once 'function.php';
if (!isset($_SESSION['login'])) {
    session_destroy();
    echo "<script>
    alert('silahkan login dulu!');
    window.location.href = 'login.php';
    </script>";
    exit;

}

$login = $_SESSION['login'];
$query = mysqli_query($conn, "SELECT * FROM user WHERE id = $login");

if (mysqli_num_rows($query) === 0) {
    session_destroy();
    echo "<script>
    alert('sesi anda telah berakhir! harus login dulu!');
    window.location.href = 'login.php';
    </script>";
    exit();
}

?>