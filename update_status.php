<?php
include 'db.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Unauthorized access.";
    exit();
}

// Check if item ID is provided
if (isset($_POST['id'])) {
    $item_id = intval($_POST['id']);
    $donor_id = $_SESSION['user_id'];

    // Get the item (only by prepared statement)
    $stmt = $conn->prepare("SELECT user_id FROM items WHERE id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "Item not found.";
        exit();
    }

    $item = $result->fetch_assoc();

    // Check if current user is the donor
    if ($donor_id != $item['user_id']) {
        echo "Only the donor can mark this item as taken.";
        exit();
    }

    // Get the last claimer (last person who messaged donor about this item)
    $msg_stmt = $conn->prepare("
        SELECT sender_id 
        FROM messages 
        WHERE item_id = ? AND receiver_id = ?
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $msg_stmt->bind_param("ii", $item_id, $donor_id);
    $msg_stmt->execute();
    $msg_result = $msg_stmt->get_result();

    if ($msg_result->num_rows === 0) {
        echo "No user has requested this item yet.";
        exit();
    }

    $claimer_id = $msg_result->fetch_assoc()['sender_id'];

    // Update the item as claimed by that user
    $update_stmt = $conn->prepare("UPDATE items SET claimed_by = ?, status = 'taken' WHERE id = ?");
    $update_stmt->bind_param("ii", $claimer_id, $item_id);

    if ($update_stmt->execute()) {
        header("Location: profile.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }

} else {
    echo "Invalid request.";
}
?>
