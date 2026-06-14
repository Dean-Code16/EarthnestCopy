<?php
include '../connect.php';

// Retrieve and sanitize values from the POST request in one step
$name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$subject = mysqli_real_escape_string($conn, $_POST['subject'] ?? '');
$message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');
   

// Insert the values into the database
$sqlFeedback = "INSERT INTO feedback (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

//use try and catch method to ensure that the code is working and catch any errors beofre the site crash
try {
    if (mysqli_query($conn, $sqlFeedback)) {
        mysqli_close($conn);
        echo "Your feedback has been submitted successfully!";
        exit();
    }
} catch (mysqli_sql_exception $e) {
    mysqli_close($conn);
    // Check for duplicate entry error code (1062)
    if ($e->getCode() === 1062) {
        echo "Error: This email has already been used to submit feedback.";
    } else {
        echo "Error: " . $e->getMessage();
    }
    exit();
}
?>
