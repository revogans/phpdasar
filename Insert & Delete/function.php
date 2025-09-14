<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "phpdasar");

// Fungsi untuk menjalankan query SELECT
function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi untuk menambah data mahasiswa
function tambah($data) {
    global $conn;

    // Keamanan dari XSS
    $nrp     = htmlspecialchars($data["nrp"]);
    $nama    = htmlspecialchars($data["nama"]);
    $email   = htmlspecialchars($data["email"]);
    $jurusan = htmlspecialchars($data["jurusan"]);


    // Cek apakah ada file yg diupload
    if (isset($_FILES["gambar"]["name"]) && $_FILES["gambar"]["error"] === 0) {
        $target_dir = "img/";
        $gambar = uniqid() . ".jpg"; // beri nama unik
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $gambar);
    }

    // Query ke database
    $query = "INSERT INTO mahasiswa (nrp, nama, email, jurusan, gambar) 
              VALUES ('$nrp', '$nama', '$email', '$jurusan', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


?>
