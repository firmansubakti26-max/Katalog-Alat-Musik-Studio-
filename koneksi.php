<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "katalog_alat_musik_studio";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi){
    die("Koneksi Gagal : " . mysqli_connect_error());
}else{
    echo "";
}

?>