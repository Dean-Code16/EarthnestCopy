<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Wall Art</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script.js"></script>


</head>

<body class="art-gallery-page">

<!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
      <a class="navbar-brand" href="index.html">
        <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6" alt="Earthnest Logo" class="navbar-logo d-inline-block align-top">
        Earthnest Studio
        <span class="tagline d-block">Nature’s Artistry for Your Home</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="collections.php">Collections</a></li>
          <li class="nav-item"><a class="nav-link" href="wall-art.php">Wall Art</a></li>
          <li class="nav-item"><a class="nav-link" href="sculptures.php">Sculptures</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
          <!-- Read Aloud Feature integrated into menu to prevent orphan spacing -->
          <li class="nav-item">
            <button class="btn btn-outline-light btn-sm navbar-listen-btn" onclick="speakText('main')" aria-label="Read page content aloud">
              🔊 Listen
            </button>
          </li>
        </ul>
      </div>
    </nav>

  <main id="main">
    <div class="container mt-4">
      <h1 class="text-center">Wall art</h1>
      <div class="gallery" id="gallery">
        <p>Loading gallery...</p>
      </div>
      <script>$(document).ready(() => displayGallery('wall'));</script>
    </div>
  </main>




<footer class="footer">
  <p>&copy; 2024 Earthnest Studio. All rights reserved.</p> 
</footer>

</body>
</html>