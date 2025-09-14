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

//Fungsi menampilkan semua data mahasiswa
function get_all_mahasiswa() {
    global $conn;
    $query = "SELECT * FROM mahasiswa";
    $result = mysqli_query($conn, $query);
    return $result;

}
// fungsi untuk add user
function add_user($username, $password) {
    global $conn;
    $encrypt = password_hash($password, PASSWORD_BCRYPT);
    $query = "INSERT INTO user (username, password) VALUES ('$username', '$encrypt')";
    $result = mysqli_query($conn, $query);
    return $result;
}
// fungsi untuk mendapatkan user berdasarkan username
function get_user_by_username($username) {
    global $conn;
    $query = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($conn, $query);
    return $result; // kembalikan array user kalau ada
}



// fungsi untuk mendapatkan user berdasarkan id 
function get_user_by_id($id) {
    global $conn;
    $query = "SELECT * FROM user WHERE id=$id";
    $result = mysqli_query($conn, $query);
    return $result;
}

// fungsi untuk menampikan semua user
function view_user() {
    global $conn;
    $query = "SELECT * FROM user ";
    $result = mysqli_query($conn, $query);
    return $result;
}

// fungsi untuk menampikan mahasiswa berdasarkan id
function get_mahasiswa_by_id($id) {
    global $conn;
    $query = "SELECT * FROM mahasiswa WHERE id = $id";
    $result = mysqli_query($conn, $query);
    return $result;
}


// Fungsi tambah data
function tambah($data) {
    global $conn;

    // Keamanan dari XSS
    $nrp     = htmlspecialchars($data["nrp"]);
    $nama    = htmlspecialchars($data["nama"]);
    $email   = htmlspecialchars($data["email"]);
    $jurusan = htmlspecialchars($data["jurusan"]);

    // Inisialisasi gambar
    $gambar = "";

    // Wajib upload file
    if (isset($_FILES["gambar"]["name"]) && $_FILES["gambar"]["error"] === 0) {
     

    $target_dir   = "img/";
    $fileName     = $_FILES["gambar"]["name"];
    $fileTmpName  = $_FILES["gambar"]["tmp_name"];
    $fileSize     = $_FILES["gambar"]["size"];
    $fileExt      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedFile  = ["jpg", "png", "jpeg"];
    

    // Cek ekstensi
    if (!in_array($fileExt, $allowedFile)) {
       echo "<script>alert('Hanya file jpg, png, dan jpeg yang diizinkan');</script>";
       return false;
    } 

    // batasi ukuran file
    if ($fileSize > 2000000) {
        echo "<script>alert('Ukuran File terlalu besar');</script>";
       return false;
    }

 // jika lolos dua-duanya
    $gambar = uniqid() . "." . $fileExt;
    // Pindahkan file
    move_uploaded_file($fileTmpName, $target_dir . $gambar);
 }

    // Query ke database
    $query = "INSERT INTO mahasiswa (nrp, nama, email, jurusan, gambar) 
              VALUES ('$nrp', '$nama', '$email', '$jurusan', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// function hapus data 
function delete_mahasiswa($id) {
    global $conn;
    $query = "DELETE FROM mahasiswa WHERE id=$id";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        echo "<script>alert('berhasil hapus')<script>;";
        header("Location: index.php");   
    }
}

// Function untuk edit
function edit_mahasiswa($id, $nrp, $nama, $email, $jurusan, $gambar) {
    global $conn;
    if (empty($gambar)) {
        $gambar = $gambar['gambar_lama'];
    }
    $query = "UPDATE mahasiswa SET nrp='$nrp', nama='$nama', email='$email', jurusan='$jurusan', gambar='$gambar' WHERE id=$id";

    $result = mysqli_query($conn, $query);
    return $result;


}


// Function untuk search
function searchs($keyword) {
    global $conn;
    $query = "SELECT * FROM mahasiswa WHERE nama LIKE '%$keyword%' OR nrp LIKE '%$keyword%' OR email LIKE '%$keyword%' OR jurusan LIKE '%$keyword%'";
    $result = mysqli_query($conn, $query);
    return $result;

}
?>
