<?php

include 'koneksi.php';

$nama_gitar = $_POST['nama_gitar'];
$merk       = $_POST['merk'];
$jenis      = $_POST['jenis'];
$harga      = $_POST['harga'];
$stok       = $_POST['stok'];

mysqli_query($koneksi,
"INSERT INTO tb_gitar
VALUES(
'',
NULL,
'$nama_gitar',
'$merk',
'$jenis',
'$harga',
'$stok'
)");

header("location:index.php");

?>