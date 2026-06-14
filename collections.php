<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Collections</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">

</head>

<body>

<!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
    
      <a class="navbar-brand" href="index.html" aria-label="Earthnest Studio Home">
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


<main class="main" id="main">

<div class="container collections-container">

  <h2>Featured collections</h2>

    <div class="row mt-3">
      <div class="col-md-6 art-box">
        <a href="wall-art.php"  class="collection-link" >
          <img src="Images/Home_page/abst_collage.png" class="collection-box" alt="Abstract botanical collage with modern lines">
          <h6 class="collection-title">Wall art</h6>
        </a> 
      </div>

      <div class="col-md-6 art-box">
        <a href="sculptures.php" class="collection-link">
          <img src="Images/Home_page/stone_wood.png" class="collection-box" alt="Sculptural harmony in stone and wood">
          <h6 class="collection-title">Sculptures</h6>
        </a>
      </div>
    </div>

    
    <?php
    //connect to db
    include 'connect.php';
    //assign variable of order to auto ASC (ascending by default)
    $order = "ASC";
    //check if user submitted the sort form via POST
    if(isset($_POST['order']))
    {
      //if POST data exists, use the selected sort order (ASC or DESC)
      $order = $_POST['order'];
    }
    ?>

  <div class="sorting-toolbar d-flex justify-content-between align-items-center">
    <form method="post" class="sorting-form d-flex">
      <select name="order" class="form-select" aria-label="Sort products by name order">
        <option value="ASC">Ascending</option>
        <option value="DESC">Descending</option>
      </select>
      <button type="submit" class="btn btn-dark">Sort</button>
    </form>
    
    


    <!-- Adding Decor -->
    <button class="btn btn-dark">
      <a href="add.html" class="text-white text-decoration-none">Add Decor</a>
    </button>

  </div>

    <div class="table-box table-responsive">
      <table class="table" id="table">

        <thead>
          <tr>
            <th class="table-col-fixed">Collection ID</th>
            <th class="table-col-fixed">Product</th>
            <th class="table-col-fixed">Category</th>
            <th class="table-col-fixed">Actions</th>
          </tr>
        </thead>

        <tbody id="productTableBody">
    
          <?php
          require_once 'connect.php';
          //define sql statement to fetch collection pieces sorted by category
          $sql = "SELECT * FROM product ORDER BY category $order";
          //run query to list the collection pieces
          $result = mysqli_query($conn, $sql) or die("Error: " . mysqli_error($conn));
          //while there are results to fetch, display them in the table
          while ($row = mysqli_fetch_assoc($result)) {
            //display collection pieces in table rows
              echo "<tr>";
              //display the product ID
              echo "<td>" . $row['productID'] . "</td>";
              //display the product name
              echo "<td>" . $row['decorName'] . "</td>";
              //display the product category
              echo "<td>" . $row['category'] . "</td>";
              //display edit and delete buttons for each product
              echo '<td class="d-flex gap-1">';
              echo '<button class="btn btn-sm btn-primary" aria-label="Edit product ' . htmlspecialchars($row['decorName']) . '"> <a href="edit.php?productID=' . $row['productID'] . '" class="text-white text-decoration-none">Edit </a></button>';
              echo '<button onclick="deleteProduct(' . $row['productID'] . ')" class="btn btn-sm btn-danger" aria-label="Delete product ' . htmlspecialchars($row['decorName']) . '">Delete</button>';
              echo '</td>';
              //close the table row
              echo "</tr>";
          }
          //free result set and close connection
          mysqli_free_result($result);
          mysqli_close($conn);
          ?>
        </tbody>

      </table>
    </div>

    
          

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</main>



<footer class="footer">
  <p>&copy; 2024 Earthnest Studio. All rights reserved.</p> 
</footer>



</body>
</html>
