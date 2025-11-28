<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];

    // Delete messages where the user is sender or receiver
    $conn->query("DELETE FROM messages WHERE sender_id = $user_id OR receiver_id = $user_id");

    // Delete items donated by the user
    $conn->query("DELETE FROM items WHERE user_id = $user_id");

    // Finally delete the user
    $conn->query("DELETE FROM users WHERE id = $user_id");

    header("Location: admin_panel.php");
    exit();
}
?>
