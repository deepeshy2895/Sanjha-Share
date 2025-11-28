<?php
include 'db.php';
session_start();

// If user not logged in, redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['send'])) {
    $item_id     = intval($_POST['item_id']);
    $receiver_id = intval($_POST['receiver_id']);
    $sender_id   = $_SESSION['user_id'];
    $message     = trim($_POST['message']);

    if (!empty($message)) {
        // Prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO messages (item_id, sender_id, receiver_id, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $item_id, $sender_id, $receiver_id, $message);

        if ($stmt->execute()) {
            // Redirect back to item with success
            header("Location: index.php?msg=sent");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        header("Location: index.php?msg=empty");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
