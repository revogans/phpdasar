<?php 
$mahasiswa = [
	["Revo Riwansyah", "09898876", "Sistem Informasi", "revo@gmail.com"],
	["Yuki Kinaso", "098633456", "Teknik Informatika", "yuki@gmail.com"],
	["Sarah Ukmas", "09887445656", "Kedokteran", "sarah@gmail.com"]
];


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
 	<?php foreach( $mahasiswa as $mhs) : ?>
 	<ul>
 		<li>Nama : <?= $mhs[0]; ?></li>
 		<li>Nrp : <?= $mhs[1]; ?></li>
 		<li>Jurusan : <?= $mhs[2]; ?></li>
 		<li>Email : <?= $mhs[3]; ?></li>
 	</ul>
 <?php endforeach; ?>
 
 </body>
 </html>