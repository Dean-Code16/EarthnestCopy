<?php
// getProducts.php - Fetches products from the database and returns them as JSON
include '../connect.php';

// Get the category from the query parameters, if provided
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
// Build the SQL query based on whether a category filter is applied
if ($category) {
    //insert into sql statement
    $sql = "SELECT productID, decorName, category, photo, alt FROM product WHERE category = '$category'";
} else {
    $sql = "SELECT productID, decorName, category, photo, alt FROM product";
}
// Execute the query and fetch the results
$result = mysqli_query($conn, $sql);
$products = [];
// Loop through the results and store them in an array
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
// Close the database connection and return the products as JSON
mysqli_close($conn);
header('Content-Type: application/json');
echo json_encode($products);
?>
