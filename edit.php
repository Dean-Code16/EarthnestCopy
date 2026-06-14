<?php
require_once 'connect.php';

$productID = isset($_GET['productID']) ? intval($_GET['productID']) : 0;
if ($productID <= 0) {
    header("Location: collections.php?error=true");
    exit();
}

$sql = "SELECT * FROM product WHERE productID = $productID";
$result = mysqli_query($conn, $sql) or die("Error: " . mysqli_error($conn));
if (mysqli_num_rows($result) === 0) {
    mysqli_close($conn);
    header("Location: collections.php?error=true");
    exit();
}

$row = mysqli_fetch_assoc($result);
mysqli_free_result($result);
mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Product</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</head>

<body class="add-page">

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

<!--EDIT FORM -->
<main id="main">
    <div class="form-section-card">
        <h3>Edit Decor</h3>
        <p class="text-center">Edit decor no <?php echo $productID; ?></p>
        <div class="form-content-column">
                
                 <!--enter selected decor name to edit from collections.php--> 
                <form action="php/editProduct.php" method="post" enctype="multipart/form-data" class="contact-form">
                    <input type="hidden" name="productID" value="<?php echo $productID; ?>">

                    <label>Decor Name:</label>
                    <input class="form-control" type="text" id="decorName" name="decorName" value="<?php echo htmlspecialchars($row['decorName']); ?>" required>

                    <label>Category:</label>
                    <select class="form-select mb-3" id="category" name="category" required>
                        <option value="wall" <?php echo ($row['category'] == 'wall') ? 'selected' : ''; ?>>Wall art</option>
                        <option value="sculpture" <?php echo ($row['category'] == 'sculpture') ? 'selected' : ''; ?>>Sculpture</option>
                    </select>

                 
                    <label>Photo filename:</label>
                    <input class="form-control" type="file" id="photo" name="photo">

                    <label>Alt Text (Accessibility):</label>
                    <input class="form-control" type="message" id="alt" name="alt" value="<?php echo htmlspecialchars($row['alt']); ?>" required placeholder="Describe image for screen readers">

                    <button class="btn btn-primary mt-3" type="submit">Save Changes</button>
                    <button type="button" class="btn btn-secondary mt-3" onclick="backToCollections()">Cancel</button>
                </form>
                
        </div>       
    </div>
</main>




<footer class="footer">
  <p>&copy; 2024 Earthnest Studio. All rights reserved.</p> 
</footer>


</body>
</html>