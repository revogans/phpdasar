<?php
require 'function.php';
require 'auth.php';

if (isset($_GET['edit'])) {
    $id = $_GET['id'];
}
$mahasiswa = get_mahasiswa_by_id($id);

if (isset($_POST["submit_edit"])) {
    $id      = $_POST['id'];
    $nrp     = $_POST['nrp'];
    $nama    = $_POST['nama'];
    $email   = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    // default: gambar lama
    $gambar = $_POST['gambar_lama'];

    // cek apakah user upload gambar baru
    if (!empty($_FILES["gambar"]["name"]) && $_FILES["gambar"]["error"] === 0) {
        $target_dir  = "img/";
        $fileName    = $_FILES["gambar"]["name"];
        $fileTmpName = $_FILES["gambar"]["tmp_name"];
        $fileSize    = $_FILES["gambar"]["size"];
        $fileExt     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedFile = ["jpg", "png", "jpeg"];

        // validasi ekstensi
        if (!in_array($fileExt, $allowedFile)) {
            echo "<script>alert('Hanya file jpg, png, dan jpeg yang diizinkan');
            window.history.back();
            </script>";
            exit;
            
            
        }

        // validasi ukuran
        if ($fileSize > 2000000) {
            echo "<script>alert('Ukuran file terlalu besar');
            window.history.back();
            </script>";
            exit;
        }

        // jika lolos
        $gambar = uniqid() . "." . $fileExt;
        move_uploaded_file($fileTmpName, $target_dir . $gambar);
    }

    if (edit_mahasiswa($id, $nrp, $nama, $email, $jurusan, $gambar)) {
        echo "<script>
                alert('Data berhasil diedit!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diedit!');
                window.history.back();;
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data">

   <?php while($mhs = $mahasiswa->fetch_assoc()) : ?>
    <input type="hidden" name="id" value="<?= $mhs['id']; ?>">

    <ul>
            <li>
                <label for="nrp">NRP :</label>
                <input type="text" name="nrp" id="nrp" value="<?= $mhs['nrp']; ?>">
            </li>
            <li>
                <label for="nama">Nama :</label>
                <input type="text" name="nama" id="nama" value="<?= $mhs['nama']; ?>">
            </li>
            <li>
                <label for="email">Email :</label>
                <input type="text" name="email" id="email" value="<?= $mhs['email']; ?>">
            </li>
            <li>
                <label for="jurusan">Jurusan :</label>
                <input type="text" name="jurusan" id="jurusan" value="<?= $mhs['jurusan']; ?>">
            </li>
            <li>
                 <label for="gambar_lama">Gambar :</label>
                <!-- // gambar lama -->
                <input type="hidden" name="gambar_lama" id="gambar_lama" value="<?= $mhs['gambar']; ?>">
                <img src="img/<?= $mhs['gambar']; ?>" width="100" alt="Gambar Lama"><br>
                
                <input type="file" name="gambar" id="gambar">
            </li>

            <li>
                <button type="submit" name="submit_edit">Edit Data</button>
            </li>
        </ul>
        <?php endwhile; ?>
    </form>
</body>
</html>