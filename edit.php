<?php
// edit.php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $stok = (int)$_POST['stok'];

    $stmt = mysqli_prepare($koneksi, "UPDATE buku SET judul = ?, penulis = ?, stok = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'ssii', $judul, $penulis, $stok, $id);
    mysqli_stmt_execute($stmt);

    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$buku = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$buku) {
    echo "Buku tidak ditemukan. <a href='index.php'>Kembali</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Buku</title></head>
<body>
  <h2>Edit Buku</h2>
  <form method="POST">
    <input type="hidden" name="id" value="<?= $buku['id'] ?>">
    Judul: <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required><br><br>
    Penulis: <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required><br><br>
    Stok: <input type="number" name="stok" min="0" value="<?= $buku['stok'] ?>" required><br><br>
    <button type="submit">Perbarui</button>
  </form>
  <p><a href="index.php">Batal, kembali ke daftar</a></p>
</body>
</html>
