<?php 
// koneksi ke database
require 'function.php';
require 'auth.php';



$get_all_mahasiswa = get_all_mahasiswa(); // baru panggil function masih objek mentah query
$jumlahDataPerHalaman = 2;
$TotalData = mysqli_num_rows($get_all_mahasiswa); // ada 6 baris data di database
$jumlahHalaman = ceil($TotalData / $jumlahDataPerHalaman); // bulatkan ke atas
$pages = (isset($_GET["page"])) ? $_GET["page"] : 1;
if ($pages < 1) {
    $pages = 1;
}
// halaman 2, awal data 3


$awalData = ($jumlahDataPerHalaman * $pages) - $jumlahDataPerHalaman;


$mahasiswa = query("SELECT * FROM mahasiswa LIMIT $awalData, $jumlahDataPerHalaman");


// Tombol Search diketik
if (isset($_POST["submit"])) {
	$mahasiswa = searchs($_POST["search"]);
	
} 

// delete mahasiswa
if (isset($_GET["delete"])) {
	$id = $_GET["id"];
	delete_mahasiswa($id);
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Halaman Admin</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

	<h1>Daftar Mahasiswa</h1>
	<a href="logout.php">Logout</a>
	<form action="" method="post">
		<input type="text" name="search" id="search" placeholder="search" autocomplete="off">
		<button type="submit" name="submit">search</button>
	</form>
	<a href="tambah.php">Tambah data mahasiswa</a>
	<br>
	<div class="jenis">
		<p>Jenis kelamin</p>
	</div>
	<br>

	<table>
		<tr>
			<th>No.</th>
			<th>Aksi</th>
			<th>Gambar</th>
			<th>NRP</th>
			<th>Nama</th>
			<th>Email</th>
			<th>Jurusan</th>
		</tr>
<?php $i = 1; ?>
<?php foreach($mahasiswa as $row) : ?>
		<tr>
			<td><?= $i; ?></td>
			<td>
				<a href="edit.php?edit&id=<?= $row['id']; ?>">ubah</a> |
				<a href="index.php?delete=1&id=<?= $row['id']; ?>">hapus</a>
			</td>
			<td><img src="img/<?= $row["gambar"]; ?>" width="50"></td>
			<td><?= $row["nrp"]; ?></td>
			<td><?= $row["nama"]; ?></td>
			<td><?= $row["email"]; ?></td>
			<td><?= $row["jurusan"]; ?></td>
		</tr>
<?php $i++; ?>
<?php endforeach; ?>
	</table>
<!-- pagination -->
 <div style="margin-left: 5%; padding: 10px; display: flex; gap: 15px;">
 <?php if ($pages > 1): ?>
	<button style="background-color: red; color: white;"><a href="index.php?page=<?= $pages - 1 ?>">← Prev</a></button>
<?php endif; ?>

<?php if ($pages < $jumlahHalaman): ?>
	<button style="background-color: red; color: white;"><a href="index.php?page=<?= $pages + 1 ?>">Next →</a></button>
<?php endif; ?>
 </div>

</body>
</html>