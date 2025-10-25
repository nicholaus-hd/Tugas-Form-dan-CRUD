<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cerita Singkat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="bg-dark text-light">  
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-warning">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-warning" href="home.php">Cerita Singkat</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="write.php">Tulis</a></li>
          <li class="nav-item"><a class="nav-link" href="aksi.php">Baca</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="text-center py-3">
    <p class="lead">Baca dan Bagikan Cerita Singkat Random-mu</p>
  </header>

  <section class="container my-4">
    <div class="d-flex ">
      <button onclick="showRandomStory()" class="btn btn-warning mb-3">Cerita Acak</button>
    </div>
    <div id="storyDisplay" class="mt-3 p-2 border rounded bg-secondary text-light">
      <?php
      // Show a random story directly on the home page
      include 'koneksi.php';
      $sql = "SELECT * FROM stories ORDER BY RAND() LIMIT 1";
      $result = $koneksi->query($sql);
      
      if ($result->num_rows > 0) {
          $row = $result->fetch_assoc();
          $displayAuthor = $row['anon'] ? 'Anonymous' : $row['author'];
          
          echo "<div class='card bg-dark border-warning'>";
          echo "<div class='card-body'>";
          echo "<h5 class='card-title text-warning'>" . $row['kategori'] . " - " . $row['mood'] . "</h5>";
          if($row['news']) {
              echo "<span class='badge bg-info'>Berita</span>";
          }
          echo "<p class='card-text text-light mt-2'>" . $row['story'] . "</p>";
          echo "<small class='text-light'>Oleh: " . $displayAuthor . "</small>";
          echo "</div></div>";
      } else {
          echo "<p class='text-center'>Belum ada cerita. Jadilah yang pertama menulis!</p>";
      }
      $koneksi->close();
      ?>
    </div>
  </section>

  <section class="text-center my-5">
    <a href="aksi.php" class="btn btn-warning">Baca Cerita</a>
    <a href="write.php" class="btn btn-outline-warning">Tulis Cerita</a>
  </section>

  <script>
    function showRandomStory(){
      location.reload();
    }
  </script>

</body>
</html>