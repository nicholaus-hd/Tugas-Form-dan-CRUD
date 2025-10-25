<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Stories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-dark text-light">

  <audio src="backsound/Another colony (Tender mix).mp3" autoplay loop></audio>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-warning">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-warning" href="home.php">Cerita Singkat</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="write.php">Tulis</a></li>
          <li class="nav-item"><a class="nav-link active" href="aksi.php">Baca</a></li>

        </ul>
      </div>
    </div>
  </nav>

  <section class="container my-4">
    <h2>Semua Cerita</h2>
    <div id="allStories">
      <?php
      include 'koneksi.php';
      
      $sql = "SELECT * FROM stories";
      $result = $koneksi->query($sql);
      
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              $displayAuthor = $row['anon'] ? 'Anonymous' : $row['author'];
              
              echo "<div class='story-item card bg-dark border-warning mb-3'>";
              echo "<div class='card-body'>";
              echo "<div class='d-flex justify-content-between align-items-start'>";
              echo "<h5 class='card-title text-warning'>" . $row['kategori'] . " - " . $row['mood'] . "</h5>";
              if($row['news']) {
                  echo "<span class='badge bg-info'>Berita</span>";
              }
              echo "</div>";
              echo "<p class='card-text text-light'>" . $row['story'] . "</p>";
              echo "<div class='d-flex justify-content-between align-items-center'>";
              echo "<small class='text-light'>Oleh: " . $displayAuthor . "</small>";
              echo "<div class='action-buttons'>";
              echo "<a href='edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-warning me-1'>Edit</a>";
              echo "<a href='hapus.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Hapus cerita ini?\")'>Hapus</a>";
              echo "</div>";
              echo "</div>";
              echo "</div>";
              echo "</div>";
          }
      } else {
          echo "<p class='text-center'>Belum ada cerita. Jadilah yang pertama menulis!</p>";
      }
      
      $koneksi->close();
      ?>
    </div>
  </section>
  <section class="text-center my-5">
    <a href="home.php" class="btn btn-warning">Kembali ke Home</a>
    <a href="write.php" class="btn btn-outline-warning">Tulis Cerita</a>
  </section>
</body>
</html>