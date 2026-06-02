<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Drum</title>

    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="container">

<h2>Katalog Drum 🥁</h2>

<a href="tambah_drum.php" class="btn">
+ Tambah Drum
</a>

<br><br>

<a href="index.php" class="btn">
Data Gitar
</a>

<a href="efek.php" class="btn">
Data Efek
</a>

<table>

<tr>
    <th>No</th>
    <th>Nama Drum</th>
    <th>Merk</th>
    <th>Tipe</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php

$no = 1;

$query = mysqli_query($koneksi,
"SELECT * FROM tb_drum");

while($data = mysqli_fetch_array($query)){

?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $data['nama_drum']; ?></td>
<td><?php echo $data['merk']; ?></td>
<td><?php echo $data['tipe']; ?></td>
<td>Rp <?php echo number_format($data['harga']); ?></td>
<td><?php echo $data['stok']; ?></td>

<td>

<a class="action-btn edit"
href="edit_drum.php?id=<?php echo $data['id_drum']; ?>">
Edit
</a>

<a class="action-btn delete"
href="hapus_drum.php?id=<?php echo $data['id_drum']; ?>"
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