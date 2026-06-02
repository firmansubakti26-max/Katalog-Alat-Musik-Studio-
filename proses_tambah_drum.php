<?php

include 'koneksi.php';

$nama_drum = $_POST['nama_drum'];
$merk      = $_POST['merk'];
$tipe      = $_POST['tipe'];
$harga     = $_POST['harga'];
$stok      = $_POST['stok'];

mysqli_query($koneksi,
"INSERT INTO tb_drum VALUES(
'',
'$nama_drum',
'$merk',
'$tipe',
'$harga',
'$stok'
)");

header("location:drum.php");

?>