<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>

    <title>Katalog Alat Musik Studio</title>

    <link rel="stylesheet" href="css/style.css">

    <script src="js/script.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>🎸 Katalog Gitar Studio</h2>

    <div class="menu">

        <a href="index.php" class="btn">
            Gitar
        </a>

        <a href="drum.php" class="btn">
            Drum
        </a>

        <a href="efek.php" class="btn">
            Efek
        </a>

    </div>

    <a href="tambah.php" class="btn tambah">
        + Tambah Gitar
    </a>

    <div class="table-container">

    <table>

        <tr>
            <th>No</th>
            <th>Nama Gitar</th>
            <th>Merk</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php

        $no = 1;

        $query = mysqli_query($koneksi,
        "SELECT * FROM tb_gitar");

        while($data = mysqli_fetch_array($query)){

        ?>

        <tr>

            <td><?php echo $no++; ?></td>

            <td><?php echo $data['nama_gitar']; ?></td>

            <td><?php echo $data['merk']; ?></td>

            <td><?php echo $data['jenis']; ?></td>

            <td>
                Rp <?php echo number_format($data['harga']); ?>
            </td>

            <td><?php echo $data['stok']; ?></td>

            <td>

                <a href="edit.php?id=<?php echo $data['id_gitar']; ?>"
                class="action-btn edit">
                    Edit
                </a>

                <a href="hapus.php?id=<?php echo $data['id_gitar']; ?>"
                class="action-btn delete"
                onclick="return confirm('Yakin ingin menghapus data?')">
                    Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

    </div>

</div>

</body>
</html>