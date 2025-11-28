<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Item - SanjhaShare</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <h1>SanjhaShare</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="add.php">Donate Item</a>
                <span class="welcome">Welcome, <?php echo $_SESSION['user_name']; ?>!</span>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <!-- Donate Form -->
    <section class="form-section">
        <div class="container form-container">
            <h2>Donate an Item</h2>

            <form action="upload.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Item Title" required>
                
                <select name="category" required>
                    <option value="">Select Category</option>
                    <option value="Clothes">Clothes</option>
                    <option value="Books">Books</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Furniture">Furniture</option>
                    <option value="Others">Others</option>
                </select>

                <textarea name="description" placeholder="Description" required></textarea>
                <input type="text" name="address" placeholder="Pickup Address" required>
                <input type="text" name="contact_info" placeholder="Your contact info (optional)">
                <input type="file" name="image" required>
                <button type="submit" name="submit">Donate</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container footer-container">
            <p>&copy; <?php echo date('Y'); ?> SanjhaShare. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
