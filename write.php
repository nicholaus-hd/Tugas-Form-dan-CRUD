<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tulis Ceritamu</title>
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
                    <li class="nav-item"><a class="nav-link active" href="write.php">Tulis</a></li>
                    <li class="nav-item"><a class="nav-link" href="aksi.php">Baca</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="container my-4">
        <h2>Tulis Ceritamu</h2>
        <form action="input.php" method="POST">
            <input type="text" name="author" placeholder="nickname (opsional)" class="form-control mb-3">

            <div class="mb-3">
                <label class="form-label">Kategori</label><br>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="kategori" id="adventure" value="Adventure" required>
                    <label class="form-check-label" for="adventure">Adventure</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="kategori" id="parody" value="Parody">
                    <label class="form-check-label" for="parody">Parody</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="kategori" id="cool" value="Cool">
                    <label class="form-check-label" for="cool">Cool</label>
                </div>
            </div>

            <label for="mood" class="form-label">Mood:</label>
            <select id="mood" name="mood" class="form-select mb-3" required>
                <option value="" selected disabled>Pilih mood...</option>
                <option value="senang">Senang</option>
                <option value="sedih">Sedih</option>
                <option value="lucu">Lucu</option>
                <option value="serius">Serius</option>
            </select>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="anon" id="anon">
                    <label class="form-check-label" for="anon">Samarkan nickname</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="news" id="news">
                    <label class="form-check-label" for="news">Kirim sebagai berita</label>
                </div>
            </div>

            <textarea name="story" rows="5" placeholder="Tulis ceritamu..." class="form-control mb-3" required></textarea>

            <button type="submit" class="btn btn-warning">Submit</button>
            <button type="reset" class="btn btn-outline-warning">Reset</button>
        </form>
    </section>
</body>
</html>