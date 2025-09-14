<?php 
// ini adalah komentar
/* ini juga komentar */
// echo, print (untuk mencetak tulisan, variabel)
// print_r (mencetak array, variabel)
// var_dump (melihat isi variabel)

// echo "hari jum'at";

// penulisan sintaks PHP
// 1. PHP di dalam HTML
// 2. HTML di dalam PHP

// Variabel dan Tipe Data
// Variabel
// variabel tidak boleh diawali dengan angka, tapi boleh diakhiri dengan angka
 $nama = "Revo";
// echo 'Halo, nama saya $nama';

//operator
// aritmatika
// + - * / %
// $x = 10;
// $y = 20;
// echo $x + $y ;

 // penggabung string / concatenation / concat
 // $nama_depan = "Lida";
 // $nama_belakang = "Jabih";
 // echo $nama_depan . " " . $nama_belakang;

 //Assignment
 // =, +=, -=, /=, %=, .=
 // $x = 1;
 // $x -= 5;
 // echo $x;
 // $nama = "Galih";
 // $nama .= " ";
 // $nama .= "Pokis";
 // echo $nama;

 // Perbandingan
 // <, >, <=, >=, ==, ===
 // var_dump(1 == "1");

 // identitas
// var_dump(1 === "1");

 // Logika
 // &&, ||, !
 $x = 30;
 var_dump($x < 20 && $x % 2 == 0);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Belajar PHP</title>
</head>
<body>
	<h1>Halo, Selamat datang <?php echo $nama; ?></h1>
	<p><?php echo "ini adalah paragraf"; ?></p>

</body>
</html>