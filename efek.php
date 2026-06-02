<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Efek</title>

    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="container">

<h2>Katalog Efek 🎛️</h2>

<a href="tambah_efek.php" class="btn">
+ Tambah Efek
</a>

<br><br>

<a href="index.php" class="btn">
Data Gitar
</a>

<a href="drum.php" class="btn">
Data Drum
</a>

<table>

<tr>
    <th>No</th>
    <th>Nama Efek</th>
    <th>Merk</th>
    <th>Jenis Efek</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php

$no = 1;

$query = mysqli_query($koneksi,
"SELECT * FROM tb_efek");

while($data = mysqli_fetch_array($query)){

?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $data['nama_efek']; ?></td>
<td><?php echo $data['merk']; ?></td>
<td><?php echo $data['jenis_efek']; ?></td>
<td>Rp <?php echo number_format($data['harga']); ?></td>
<td><?php echo $data['stok']; ?></td>

<td>

<a class="action-btn edit"
href="edit_efek.php?id=<?php echo $data['id_efek']; ?>">
Edit
</a>

<a class="action-btn delete"
href="hapus_efek.php?id=<?php echo $data['id_efek']; ?>"
onclick="return konfirmasiHapus()">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>