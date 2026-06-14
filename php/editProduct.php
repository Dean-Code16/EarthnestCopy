<?php
include '../connect.php';

if (isset($_POST['productID'])) {
    //Get and validate the data from the form
    $productID = filter_input(INPUT_POST, 'productID', FILTER_VALIDATE_INT);
    $decorName = mysqli_real_escape_string($conn, $_POST['decorName']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $alt = mysqli_real_escape_string($conn, $_POST['alt']);

    // 1. Fetch current photo path from DB to preserve it if no new file is uploaded
    $query = "SELECT photo FROM product WHERE productID = $productID";
    $res = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($res);
    $photoPath = $row['photo'] ?? '';

    // 2. Handle new file upload if provided (via $_FILES)
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "../Images/uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES['photo']['name']);
        $target = $uploadDir . $imageName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photoPath = "Images/uploads/" . $imageName;
        }
    }

    $sqlEdit = "UPDATE product SET decorName = '$decorName', category = '$category', photo = '$photoPath', alt = '$alt' WHERE productID = $productID";

    if (mysqli_query($conn, $sqlEdit)) {
        mysqli_close($conn);
        echo "<script>alert('Product updated successfully!'); window.location.href='../collections.php';</script>";
        exit();
    } else {
        $errorMsg = mysqli_error($conn);
        mysqli_close($conn);
        echo "<script>alert('Error updating product: " . addslashes($errorMsg) . "'); window.location.href='../edit.php?productID=$productID';</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid Request.'); window.location.href='../collections.php';</script>";
    exit();
}
?>
