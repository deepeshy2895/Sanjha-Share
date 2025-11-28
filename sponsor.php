<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Sponsor - Sanjha Share</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background-color: #f4f6f9;
            color: #2c3e50;
        }

        /* Top Bar */
        .top-bar {
            background: #2c3e50;
            color: #fff;
            padding: 8px 20px;
            font-size: 11px;
        }

        .top-bar .container {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 15px;
            width: 100%;
        }

        .contact-info {
            margin-right: auto;
        }

        .top-links {
            display: flex;
            gap: 10px;
        }

        .top-link {
            display: inline-block;
            padding: 5px 12px;
            background-color: #f1c40f;
            color: #2c3e50;
            font-weight: 500;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .top-link:hover {
            background-color: #27ae60;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        header {
            background: #2c3e50;
            color: white;
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 999;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        header nav a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
            font-weight: 500;
        }

        header nav a:hover {
            color: #27ae60;
        }

        .hero {
            text-align: center;
            padding: 50px 20px;
            background: #f1c40f10;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            color: #555;
        }

        .sponsor-section {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .sponsor-card {
            background: #fff;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .sponsor-card:hover {
            transform: translateY(-3px);
        }

        .sponsor-card h3 {
            margin: 0 0 10px 0;
        }

        .sponsor-card p {
            margin: 0;
            color: #555;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #2c3e50;
            color: white;
        }
    </style>
</head>

<body>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <span class="contact-info">Contact: +977 51-520635 | Email: info@sanjhashare.com</span>
            <div class="top-links">
                <a href="upcoming_event.html" class="top-link">Upcoming Events</a>
                <a href="about.html" class="top-link">About Us</a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="logo-title">
            <img src="./assets/sanjhasharelogo.png" alt="logo" height="50">
            <h3>SANJHA SHARE</h3>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Donate Item</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Become a Sponsor</h1>
        <p>Support Sanjha Share and help make a difference in the community.</p>
    </section>

    <!-- Sponsor Info Section -->
    <section class="sponsor-section">
        <div class="sponsor-card">
            <h3>Corporate Sponsorship</h3>
            <p>Partner with us as a corporate sponsor and support our ongoing charitable events.</p>
        </div>
        <div class="sponsor-card">
            <h3>Individual Sponsorship</h3>
            <p>Make a personal contribution to our cause and help those in need.</p>
        </div>
        <div class="sponsor-card">
            <h3>In-Kind Support</h3>
            <p>Donate goods, services, or resources that help our events run smoothly.</p>
        </div>
    </section>

    <!-- Sponsor Form -->
    <div class="sponsor-card">
        <h3>Register as a Sponsor</h3>
        <form action="submit_sponsor.php" method="POST">
            <label for="name">Full Name:</label><br>
            <input type="text" name="name" id="name" required style="width:50%; padding:8px; margin:5px 0;"><br>

            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" required style="width:50%; padding:8px; margin:5px 0;"><br>

            <label for="phone">Phone Number:</label><br>
            <input type="text" name="phone" id="phone" required style="width:50%; padding:8px; margin:5px 0;"><br>

            <label for="sponsor_type">Sponsor Type:</label><br>
            <select name="sponsor_type" id="sponsor_type" required style="width:50%; padding:8px; margin:5px 0;">
                <option value="">Select Type</option>
                <option value="Corporate">Corporate</option>
                <option value="Individual">Individual</option>
                <option value="In-Kind">In-Kind</option>
            </select><br>

            <label for="message">Message / Note (optional):</label><br>
            <textarea name="message" id="message" rows="3"
                style="width:50%; padding:8px; margin:5px 0;"></textarea><br>

            <button type="submit"
                style="background:#27ae60; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">Submit</button>
        </form>
    </div>


    <footer>
        &copy; 2025 Sanjha Share. All rights reserved.
    </footer>

</body>

</html>