<?php

include 'koneksi.php';

$id          = $_POST['id_gitar'];
$nama_gitar  = $_POST['nama_gitar'];
$merk        = $_POST['merk'];
$jenis       = $_POST['jenis'];
$harga       = $_POST['harga'];
$stok        = $_POST['stok'];

mysqli_query($koneksi,
"UPDATE tb_gitar SET
nama_gitar='$nama_gitar',
merk='$merk',
jenis='$jenis',
harga='$harga',
stok='$stok'
WHERE id_gitar='$id'
");

header("location:index.php");

?>