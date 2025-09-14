<?php 
// koneksi ke database
require 'function.php';
$mahasiswa = query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Halaman Admin</title>
</head>
<body>

	<h1>Daftar Mahasiswa</h1>
	<form action="" method="post">
		<input type="text" name="search" id="search" placeholder="search" autocomplete="off">
		<button type="submit" name="submit">search</button>
	</form>
	<a href="tambah.php">Tambah data mahasiswa</a>
	<br><br>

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
				<a href="#">ubah</a> |
				<a href="#">hapus</a>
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