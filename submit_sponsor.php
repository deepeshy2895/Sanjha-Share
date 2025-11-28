<?php
include 'db.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $sponsor_type = $conn->real_escape_string($_POST['sponsor_type']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO sponsors (name, email, phone, sponsor_type, message)
            VALUES ('$name', '$email', '$phone', '$sponsor_type', '$message')";

    if ($conn->query($sql)) {
        echo "<script>alert('Thank you for sponsoring Sanjha Share!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
