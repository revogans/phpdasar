<?php 
// $mahasiswa = [
// 	["Revo Riwansyah", "0409276344", "revo@gmail.com", "Sistem Informasi"],
// ["Dody Kuhapi", "0983656344", "dody@gmail.com", "Teknik Industri"]
// ];

// Array Associative
// definisnya sama seperti array numerik, kecuali
// key nya adalah string yang kita buat sendiri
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
// echo $mahasiswa[1]["tugas"][0];
 ?>
  <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title>Daftar Mahasiswa</title>
 </head>
 <body>
 	<h1>Daftar Mahasiswa</h1>
 	<?php foreach ($mahasiswa as $mhs) : ?> 
 	
 	<ul>
 		<li>
 			<img src="img/<?= $mhs["gambar"]; ?>">
 		</li>
 		<li>Nama : <?= $mhs["nama"]; ?></li>
 		<li>Nrp : <?= $mhs["nrp"]; ?></li>
 		<li>email : <?= $mhs["email"]; ?></li>
 		<li>Jurusan : <?= $mhs["jurusan"]; ?></li>
 	</ul>
 <?php endforeach; ?>
 
 </body>
 </html>