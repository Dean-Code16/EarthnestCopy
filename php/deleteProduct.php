<?php
// deleteProduct.php - Handles DELETE functionality via Ajax
include '../connect.php';

if (isset($_POST['productID'])) {
    $productID = intval($_POST['productID']);

    $sqlDelete = "DELETE FROM product WHERE productID = $productID";

    if (mysqli_query($conn, $sqlDelete)) {
        echo "Product deleted successfully.";
    } else {
        echo "Error deleting product: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>