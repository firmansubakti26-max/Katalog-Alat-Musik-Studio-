<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM tb_gitar WHERE id_gitar='$id'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Edit Data Gitar</h2>

<form method="POST" action="proses_edit.php">

<input type="hidden" name="id_gitar"
value="<?php echo $d['id_gitar']; ?>">

Nama Gitar :
<input type="text" name="nama_gitar"
value="<?php echo $d['nama_gitar']; ?>">
<br><br>

Merk :
<input type="text" name="merk"
value="<?php echo $d['merk']; ?>">
<br><br>

Jenis :
<input type="text" name="jenis"
value="<?php echo $d['jenis']; ?>">
<br><br>

Harga :
<input type="number" name="harga"
value="<?php echo $d['harga']; ?>">
<br><br>

Stok :
<input type="number" name="stok"
value="<?php echo $d['stok']; ?>">
<br><br>

<button type="submit">UPDATE</button>

</form>

</body>
</html>