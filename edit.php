<?php
include 'koneksi.php';

$id = $_GET['id'];
$sql = "SELECT * FROM stories WHERE id = $id";
$result = $koneksi->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Cerita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-warning">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-warning" href="home.php">Cerita Singkat</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="write.php">Tulis</a></li>
                    <li class="nav-item"><a class="nav-link" href="aksi.php">Baca</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="container my-4">
        <h2>Edit Cerita</h2>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <input type="text" name="author" value="<?php echo $row['author']; ?>" class="form-control mb-3">

            <div class="mb-3">
                <label class="form-label">Kategori</label><br>
                <?php
                $categories = ['Adventure', 'Parody', 'Cool'];
                foreach ($categories as $cat) {
                    $checked = $row['kategori'] == $cat ? 'checked' : '';
                    echo "<div class='form-check form-check-inline'>";
                    echo "<input class='form-check-input' type='radio' name='kategori' value='$cat' $checked required>";
                    echo "<label class='form-check-label'>$cat</label>";
                    echo "</div>";
                }
                ?>
            </div>

            <label for="mood" class="form-label">Mood:</label>
            <select name="mood" class="form-select mb-3" required>
                <?php
                $moods = ['senang' => 'Senang', 'sedih' => 'Sedih', 'lucu' => 'Lucu', 'serius' => 'Serius'];
                foreach ($moods as $value => $label) {
                    $selected = $row['mood'] == $value ? 'selected' : '';
                    echo "<option value='$value' $selected>$label</option>";
                }
                ?>
            </select>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="anon" id="anon" <?php echo $row['anon'] ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="anon">Samarkan nickname</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="news" id="news" <?php echo $row['news'] ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="news">Kirim sebagai berita</label>
                </div>
            </div>

            <textarea name="story" rows="5" class="form-control mb-3" required><?php echo $row['story']; ?></textarea>

            <button type="submit" class="btn btn-warning">Update Cerita</button>
            <a href="aksi.php" class="btn btn-outline-warning">Batal</a>
        </form>
    </section>
</body>
</html>
<?php $koneksi->close(); ?>