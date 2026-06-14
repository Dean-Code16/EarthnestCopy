<?php

include '../connect.php';

// Get form data
$decorName = mysqli_real_escape_string($conn, $_POST['decorName']?? '');
$category = mysqli_real_escape_string($conn, $_POST['category']?? '');
$alt = mysqli_real_escape_string($conn, $_POST['alt']?? '');

// Default image path
$photoPath = "";

// Check if image uploaded and handle errors
if(isset($_FILES['photo'])) {
    $uploadDir = "../Images/uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    // Create unique filename
    $imageName = time() . "_" . basename($_FILES['photo']['name']);
    $target = $uploadDir . $imageName;

    // Move uploaded image
    if(move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        $photoPath = "Images/uploads/" . $imageName;
    }
}

// Insert into database
$sql = "INSERT INTO product (decorName, category, photo, alt) VALUES ('$decorName', '$category', '$photoPath', '$alt')";

if(mysqli_query($conn, $sql)) {
    echo "<script>alert('Product added successfully!'); window.location.href='../collections.php';</script>";
    exit();
} else {
    $errorMsg = mysqli_error($conn);
    echo "<script>alert('Error adding product: " . addslashes($errorMsg) . "'); window.location.href='../add.html';</script>";
    exit();
}

mysqli_close($conn);

?>
