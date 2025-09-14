<?php 
// SUPERGLOBALS
// variabel global milik php
// merupakan Array Associative

// $_GET
// $_GET["nama"] = "Revo Riwansyah";
// $_GET["nrp"] = "0452897627";
// var_dump($_GET);
$mahasiswa = [
	[
    "nama" => "Revo Riwansyah", 
	"nrp" => "040987253",
	"email" => "revo@gmail.com",
	"jurusan" => "Sistem Informasi",
	"gambar" => "komputer.png"
    ],
    [
    "nama" => "Doddy Yunjikas", 
	"nrp" => "0408765253",
	"email" => "doddy@gmail.com",
	"jurusan" => "Teknik Industri",
	"gambar" => "amd2.png"
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>GET</title>
</head>
<body>
	<h1>Daftar Mahasiswa</h1>
	<?php foreach ($mahasiswa as $mhs) : ?>
		<ul>
			<li><a href="latihan2.php?nama=<?= $mhs["nama"]; ?>&nrp=<?= $mhs["nrp"]; ?>&email=<?= $mhs["email"]; ?>&jurusan=<?= $mhs["jurusan"]; ?>&gambar=<?= $mhs["gambar"]; ?>">
					<?= $mhs["nama"]; ?>
				</a></li>
		</ul>
	<?php endforeach; ?>

</body>
</html>