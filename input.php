<?php
include 'koneksi.php';

$author = $_POST['author'] ? $_POST['author'] : 'Guest';
$kategori = $_POST['kategori'];
$mood = $_POST['mood'];
$story = $koneksi->real_escape_string($_POST['story']);
$anon = isset($_POST['anon']) ? 1 : 0;
$news = isset($_POST['news']) ? 1 : 0;

$sql = "INSERT INTO stories (author, kategori, mood, story, anon, news) VALUES ('$author', '$kategori', '$mood', '$story', $anon, $news)";

if ($koneksi->query($sql) === TRUE) {
    // header('Location: aksi.php');
    echo "<script>alert('Cerita berhasil dikirim'); window.location.href='aksi.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

$koneksi->close();
?>

