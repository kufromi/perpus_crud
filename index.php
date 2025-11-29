<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku Perpustakaan</title>
</head>
<body>

<h2>DATA BUKU PERPUSTAKAAN</h2>
<a href="tambah.php">+ Tambah Buku</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun Terbit</th>
        <th>Genre</th>
        <th>Aksi</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($result)) :
    ?>
    <tr>
        <td><?= $row["id"]; ?></td>
        <td><?= $row["judul"]; ?></td>
        <td><?= $row["penulis"]; ?></td>
        <td><?= $row["tahun_terbit"]; ?></td>
        <td><?= $row["genre"]; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus buku ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
