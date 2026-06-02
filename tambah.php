<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>

    <link rel="stylesheet" href="css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="card">

<h2>Tambah Data Gitar 🎵</h2>

<form method="POST" action="proses_tambah.php">

<input type="text" name="nama_gitar" placeholder="Nama Gitar">

<input type="text" name="merk" placeholder="Merk">

<input type="text" name="jenis" placeholder="Jenis">

<input type="number" name="harga" placeholder="Harga">

<input type="number" name="stok" placeholder="Stok">

<button type="submit">Simpan Data</button>

</form>

</div>

</div>

</body>
</html>