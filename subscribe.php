<?php
include 'db.php'; // your existing database connection

if (isset($_POST['subscribe'])) {
    $email = $conn->real_escape_string($_POST['email']);

    // Check if the email already exists
    $check = $conn->query("SELECT * FROM newsletter_subscribers WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('You are already subscribed!'); window.location='index.php';</script>";
        exit();
    }

    // Insert new subscriber
    $sql = "INSERT INTO newsletter_subscribers (email) VALUES ('$email')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thank you for subscribing!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Subscription failed. Please try again.'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
