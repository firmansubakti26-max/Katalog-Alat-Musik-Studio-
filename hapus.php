<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,
"DELETE FROM tb_gitar WHERE id_gitar='$id'");

header("location:index.php");

?>