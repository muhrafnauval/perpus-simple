<?php
// koneksi.php
$koneksi = mysqli_connect('localhost', 'root', '', 'perpustakaan_db');

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
