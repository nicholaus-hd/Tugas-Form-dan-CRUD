<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM stories WHERE id = $id";

if ($koneksi->query($sql) === TRUE) {
    echo "<script>alert('Cerita berhasil dihapus'); window.location.href='aksi.php';</script>";
} else {
    echo "Error: " . $koneksi->error;
    echo "<br><a href='aksi.php'>Kembali ke Story</a>";
}

$koneksi->close();
?>