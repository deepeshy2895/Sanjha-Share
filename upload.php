<?php
include 'db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if form is submitted
if (isset($_POST['submit'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact_info = isset($_POST['contact_info']) ? $conn->real_escape_string($_POST['contact_info']) : null;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $upload_dir = "uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true); // create uploads folder if it doesn't exist
            }

            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                // Insert item into database
                $user_id = $_SESSION['user_id'];

                $sql = "INSERT INTO items (user_id, title, category, description, address, image, contact_info, created_at)
                        VALUES ('$user_id', '$title', '$category', '$description', '$address', '$new_file_name', '$contact_info', NOW())";

                if ($conn->query($sql) === TRUE) {
                    header("Location: index.php?success=Item donated successfully!");
                    exit();
                } else {
                    $error = "Database error: " . $conn->error;
                }
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid image type. Allowed: jpg, jpeg, png, gif.";
        }
    } else {
        $error = "Please upload an image.";
    }
} else {
    $error = "Invalid request.";
}

// If error occurs
if (isset($error)) {
    echo "<p style='color:red; text-align:center;'>$error</p>";
    echo "<p style='text-align:center;'><a href='add.php'>Go Back</a></p>";
}
?>
