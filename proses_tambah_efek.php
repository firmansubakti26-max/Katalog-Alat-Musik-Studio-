<?php

include 'koneksi.php';

$nama_efek  = $_POST['nama_efek'];
$merk       = $_POST['merk'];
$jenis      = $_POST['jenis_efek'];
$harga      = $_POST['harga'];
$stok       = $_POST['stok'];

mysqli_query($koneksi,
"INSERT INTO tb_efek VALUES(
'',
'$nama_efek',
'$merk',
'$jenis',
'$harga',
'$stok'
)");

header("location:efek.php");

?>