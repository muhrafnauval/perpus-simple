<?php
// index.php
session_start();
require 'koneksi.php';


if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// proses tambah buku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['judul'])) {
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $stok = (int)$_POST['stok'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO buku (judul, penulis, stok) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssi', $judul, $penulis, $stok);
    mysqli_stmt_execute($stmt);

    header('Location: index.php');
    exit;
}


if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM buku WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    header('Location: index.php');
    exit;
}

$hasil = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Manajemen Perpustakaan</title></head>
<body>
  <h2>Manajemen Perpustakaan</h2>
  <p>
    Login sebagai: <b><?= htmlspecialchars($_SESSION['username']) ?></b>
    | <a href="logout.php">Logout</a>
  </p>

  <h3>Tambah Buku</h3>
  <form method="POST">
    Judul: <input type="text" name="judul" required><br><br>
    Penulis: <input type="text" name="penulis" required><br><br>
    Stok: <input type="number" name="stok" min="0" value="1" required><br><br>
    <button type="submit">Simpan</button>
  </form>

  <h3>Daftar Buku</h3>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th><th>Judul</th><th>Penulis</th><th>Stok</th><th>Aksi</th>
    </tr>
    <?php while ($buku = mysqli_fetch_assoc($hasil)): ?>
      <tr>
        <td><?= $buku['id'] ?></td>
        <td><?= htmlspecialchars($buku['judul']) ?></td>
        <td><?= htmlspecialchars($buku['penulis']) ?></td>
        <td><?= $buku['stok'] ?></td>
        <td>
          <a href="edit.php?id=<?= $buku['id'] ?>">Edit</a>
          |
          <a href="index.php?hapus=<?= $buku['id'] ?>">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
