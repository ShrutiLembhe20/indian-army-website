<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];

    $sql = "INSERT INTO feedback (name, role, message, rating) 
            VALUES ('$name', '$role', '$message', '$rating')";

    if ($conn->query($sql)) {
        echo "<script>alert('Thank you for your feedback!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
