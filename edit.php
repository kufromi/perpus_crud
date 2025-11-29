<?php
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['submit'])) {
    $judul  = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $genre = $_POST['genre'];

    $stmt = mysqli_prepare($conn,
        "UPDATE buku SET judul=?, penulis=?, tahun_terbit=?, genre=? WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "ssisi", $judul, $penulis, $tahun, $genre, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
</head>
<body>

<h2>EDIT DATA BUKU</h2>

<form method="POST">
    Judul Buku: <br>
    <input type="text" name="judul" value="<?= $data['judul']; ?>" required><br><br>

    Penulis: <br>
    <input type="text" name="penulis" value="<?= $data['penulis']; ?>" required><br><br>

    Tahun Terbit: <br>
    <input type="number" name="tahun" value="<?= $data['tahun_terbit']; ?>" required><br><br>

    Genre: <br>
    <input type="text" name="genre" value="<?= $data['genre']; ?>" required><br><br>

    <button type="submit" name="submit">Update</button>
</form>

</body>
</html>
