<?php 
// koneksi ke database
require 'function.php';
require 'auth.php';

$mahasiswa = query("SELECT * FROM mahasiswa");

// Logout
if (isset($_GET["logout"])) {
	session_unset();
	session_destroy();
	header("Location: login.php");
}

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
	<a href="index.php?logout=1">Logout</a>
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

	<table style="border: 1px solid black; border-collapse: collapse;">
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

</body>
</html>