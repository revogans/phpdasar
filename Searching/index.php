<?php 
// koneksi ke database
require 'function.php';
$mahasiswa = get_all_mahasiswa();

// Tombol Search diketik
if (isset($_POST["submit"])) {
	$keyword = $_POST['search'];
    $mahasiswa = searchs($keyword); 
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
<?php while ($mhs = mysqli_fetch_assoc($mahasiswa)) : ?>
		<tr>
			<td><?= $i; ?></td>
			<td>
				<a href="edit.php?id=<?= $mhs['id']; ?>">ubah</a> |
				<a href="index.php?delete=1&id=<?= $mhs['id']; ?>">hapus</a>
			</td>
			<td><img src="img/<?= $mhs["gambar"]; ?>" width="50"></td>
			<td><?= $mhs["nrp"]; ?></td>
			<td><?= $mhs["nama"]; ?></td>
			<td><?= $mhs["email"]; ?></td>
			<td><?= $mhs["jurusan"]; ?></td>
		</tr>
<?php $i++; ?>
<?php endwhile; ?>
	</table>

</body>
</html>