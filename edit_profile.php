<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $bio = $conn->real_escape_string($_POST['bio']);
    $contact_info = $conn->real_escape_string($_POST['contact_info']);

    // Profile picture upload
    $profile_picture = $user['profile_picture']; // keep old if not changed
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $file_name = time() . '_' . $_FILES['profile_picture']['name'];
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], 'uploads/' . $file_name);
        $profile_picture = $file_name;
    }

    $sql = "UPDATE users SET bio='$bio', contact_info='$contact_info', profile_picture='$profile_picture' WHERE id=$user_id";
    if ($conn->query($sql)) {
        header("Location: profile.php");
        exit();
    } else {
        $error = "Failed to update profile";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
        }
        .profile-container h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #4CAF50;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            text-align: left;
        }
        label {
            font-weight: 500;
            margin-bottom: 5px;
            color: #444;
        }
        input[type="text"], textarea, input[type="file"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            width: 100%;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        .error {
            color: red;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>My Profile</h2>

    <?php if (!empty($user['profile_picture'])): ?>
        <img src="uploads/<?php echo $user['profile_picture']; ?>" alt="Profile Picture" class="profile-pic">
    <?php else: ?>
        <img src="https://via.placeholder.com/120" alt="Default Profile" class="profile-pic">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Bio:</label>
        <textarea name="bio"><?php echo htmlspecialchars($user['bio']); ?></textarea>

        <label>Contact Info:</label>
        <input type="text" name="contact_info" value="<?php echo htmlspecialchars($user['contact_info']); ?>">

        <label>Profile Picture:</label>
        <input type="file" name="profile_picture">

        <button type="submit" name="update">Update Profile</button>
    </form>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>
