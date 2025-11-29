<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $judul  = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $genre = $_POST['genre'];

    $stmt = mysqli_prepare($conn, 
        "INSERT INTO buku (judul, penulis, tahun_terbit, genre) VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssis", $judul, $penulis, $tahun, $genre);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>

<h2>TAMBAH DATA BUKU</h2>

<form method="POST">
    Judul Buku: <br>
    <input type="text" name="judul" required><br><br>

    Penulis: <br>
    <input type="text" name="penulis" required><br><br>

    Tahun Terbit: <br>
    <input type="number" name="tahun" required><br><br>

    Genre: <br>
    <input type="text" name="genre" required><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

</body>
</html>
