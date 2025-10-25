<?php
include 'koneksi.php';

$id = $_POST['id'];
$author = $_POST['author'];
$kategori = $_POST['kategori'];
$mood = $_POST['mood'];
$story = $koneksi->real_escape_string($_POST['story']);
$anon = isset($_POST['anon']) ? 1 : 0;
$news = isset($_POST['news']) ? 1 : 0;

$sql = "UPDATE stories SET author='$author', kategori='$kategori', mood='$mood', story='$story', anon=$anon, news=$news WHERE id=$id";

if ($koneksi->query($sql) === TRUE) {
    header('Location: aksi.php');
} else {
    echo "Error: " . $koneksi->error;
}

$koneksi->close();
?>