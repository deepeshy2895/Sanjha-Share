<?php
include 'db.php';
session_start();
include 'chatbot.php'; 
$current_user = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SanjhaShare - Share & Donate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .card {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .status-label {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <span class="contact-info">Contact: +977 51-520635 | Email: info@sanjhashare.com </span>
            <span class="events"><a href="upcoming_event.html">Upcoming Events</a></span>
            <span class="sponsor"><a href="sponsor.php">Become a Sponsor</a></span>
            <span class="about"><a href="about.html">About Us</a></span>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo-title">
                <img src="./assets/sanjhasharelogo.png" alt="main-logo">
                <h3>SANJHA SHARE</h3>
            </div>
            <nav>
                <a href="index.php">Home</a>
                <a href="add.php">Donate Item</a>
                <?php if ($current_user): ?>
                    <span class="welcome">Welcome, <?php echo $_SESSION['user_name']; ?>!</span>
                    <a href="profile.php">My Profile</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- Banner -->
    <div class="banner">
        <img class="banner-slide" src="./assets/sanjhasharecover.png" alt="Banner Image">
        <img class="banner-slide" src="./assets/sanjhasharecoversecond.png" alt="Banner Image 2">
    </div>

    <!-- Search & Filter -->
    <section class="search-section">
        <form method="GET" action="index.php" class="search-form">
            <input type="text" name="search" placeholder="Search items..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <select name="category">
                <option value="">All Categories</option>
                <?php
                $categories = ['Clothes', 'Books', 'Electronics', 'Furniture', 'Others'];
                foreach ($categories as $cat) {
                    $selected = (isset($_GET['category']) && $_GET['category'] == $cat) ? "selected" : "";
                    echo "<option value='$cat' $selected>$cat</option>";
                }
                ?>
            </select>
            <button type="submit">Filter</button>
        </form>
    </section>


    <!-- Items Grid -->
    <section class="items-section">
        <div class="container items">
            <?php
            $where = [];
            if (!empty($_GET['search'])) {
                $search = $conn->real_escape_string($_GET['search']);
                $where[] = "(title LIKE '%$search%' OR description LIKE '%$search%')";
            }
            if (!empty($_GET['category'])) {
                $category = $conn->real_escape_string($_GET['category']);
                $where[] = "category = '$category'";
            }
            $whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";
            $sql = "SELECT * FROM items $whereSQL ORDER BY created_at DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $item_id = $row['id'];
                    $link = $current_user ? "index.php#item-$item_id" : "register.php";

                    echo "<div class='card' id='item-$item_id'>";

                    // Clickable part
                    echo "<a href='$link'>
                        <img src='uploads/" . $row['image'] . "' alt='Item Image'>
                        <h3>" . $row['title'] . "</h3>
                      </a>";

                    echo "<p class='category'><b>Category:</b> " . $row['category'] . "</p>
                      <p class='desc'>" . $row['description'] . "</p>
                      <p class='address'><b>Address:</b> " . $row['address'] . "</p>";

                    if (!empty($row['contact_info'])) {
                        echo "<p class='contact'><b>Contact:</b> " . $row['contact_info'] . "</p>";
                    }

                    // Status label
                    if (!empty($row['claimed_by'])) {
                        if ($current_user == $row['user_id']) {
                            $claimer_result = $conn->query("SELECT name FROM users WHERE id=" . intval($row['claimed_by']));
                            $claimer_name = ($claimer_result && $claimer_result->num_rows > 0)
                                ? $claimer_result->fetch_assoc()['name']
                                : 'Unknown User';
                            echo "<p class='status-label' style='color:red;'><b>Already Claimed by: $claimer_name</b></p>";
                        } else {
                            echo "<p class='status-label' style='color:red;'><b>Already Claimed</b></p>";
                        }
                    } else {
                        echo "<p class='status-label' style='color:green;'><b>Available</b></p>";
                    }

                    // Owner: Mark as Claimed
                    if ($current_user == $row['user_id'] && empty($row['claimed_by'])) {
                        // Get the last sender who messaged the donor
                        $last_msg_sql = "SELECT sender_id FROM messages 
                     WHERE item_id='$item_id' AND receiver_id='$current_user'
                     ORDER BY created_at DESC LIMIT 1";
                        $last_msg_result = $conn->query($last_msg_sql);

                        if ($last_msg_result && $last_msg_result->num_rows > 0) {
                            $claimer_id = $last_msg_result->fetch_assoc()['sender_id'];
                            echo "<form method='POST' action='update_status.php'>
                <input type='hidden' name='id' value='$item_id'>
                <input type='hidden' name='claimer_id' value='$claimer_id'>
                <button type='submit'>Mark as Taken / Claimed</button>
              </form>";
                        }
                    }


                    // Chat section
                    if ($current_user) {
                        echo "<div class='chat-container'>";
                        $msg_sql = "SELECT * FROM messages WHERE item_id='$item_id' AND 
                                (sender_id='$current_user' OR receiver_id='$current_user')
                                ORDER BY created_at ASC";
                        $msg_result = $conn->query($msg_sql);

                        if ($msg_result->num_rows > 0) {
                            echo "<div class='chat-messages'>";
                            while ($msg = $msg_result->fetch_assoc()) {
                                $class = ($msg['sender_id'] == $current_user) ? "sender" : "receiver";
                                echo "<div class='chat-message $class'>" . htmlspecialchars($msg['message']) . "</div>";
                            }
                            echo "</div>";
                        }

                        // Determine receiver
                        if ($current_user == $row['user_id']) {
                            $last_msg_sql = "SELECT sender_id FROM messages WHERE item_id='$item_id' AND receiver_id='$current_user' ORDER BY created_at DESC LIMIT 1";
                            $last_msg_result = $conn->query($last_msg_sql);
                            $receiver_id = ($last_msg_result && $last_msg_result->num_rows > 0)
                                ? $last_msg_result->fetch_assoc()['sender_id']
                                : 0;
                        } else {
                            $receiver_id = $row['user_id'];
                        }

                        // Chat input
                        if ($receiver_id > 0) {
                            echo "<form method='POST' action='send_message.php' class='chat-form'>
                                <input type='hidden' name='item_id' value='$item_id'>
                                <input type='hidden' name='receiver_id' value='$receiver_id'>
                                <input type='text' name='message' placeholder='Type your message...' required>
                                <button type='submit' name='send'><i class='fas fa-paper-plane'></i></button>
                              </form>";
                        }

                        echo "</div>"; // chat-container
                    }

                    echo "</div>"; // card
                }
            } else {
                echo "<p style='text-align:center; grid-column:1/-1;'>No items found.</p>";
            }
            ?>
        </div>
    </section>


    <?php
    $items_count = $conn->query("SELECT COUNT(*) as total FROM items")->fetch_assoc()['total'];
    $users_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
    $categories_count = count(['Clothes', 'Books', 'Electronics', 'Furniture', 'Others']);
    ?>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container stats-container">
            <h2>Our Impact</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3 id="items-count">0</h3>
                    <p>Total Items Donated</p>
                </div>
                <div class="stat-card">
                    <h3 id="users-count">0</h3>
                    <p>Active Users</p>
                </div>
                <div class="stat-card">
                    <h3 id="categories-count">0</h3>
                    <p>Categories</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2>What People Say</h2>
            <div class="testimonials-slider">
                <?php
                $sql = "SELECT * FROM testimonials ORDER BY created_at DESC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='testimonial-card'>
                            <div class='testimonial-image'>
                                <img src='uploads/" . $row['image'] . "' alt='" . htmlspecialchars($row['name']) . "'>
                            </div>
                            <p class='testimonial-message'>\"" . htmlspecialchars($row['message']) . "\"</p>
                            <h4 class='testimonial-name'>" . htmlspecialchars($row['name']) . "</h4>
                            <span class='testimonial-role'>" . htmlspecialchars($row['role']) . "</span>
                          </div>";
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter-section">
        <div class="container">
            <h2>Stay Updated</h2>
            <p>Subscribe to our newsletter to receive updates on new donations and campaigns.</p>
            <form class="newsletter-form" action="subscribe.php" method="POST">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" name="subscribe">Subscribe</button>
            </form>
        </div>
    </section>


    <!-- Footer -->
    <footer>
        <div class="container footer-container">
            <div class="footer-grid">
                <div class="footer-section about">
                    <img src="./assets/sanjhasharelogo.png" alt="main-logo">
                    <h3>About SanjhaShare</h3>
                    <p>Helping the community by sharing and donating items that others need.</p>
                </div>
                <div class="footer-section links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="add.php">Donate Item</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    </ul>
                </div>
                <div class="footer-section follow-us">
                    <h3>Follow Us</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> SanjhaShare. All rights reserved.
        </div>
    </footer>

    <script>
        // Banner Slider
        let slides = document.querySelectorAll(".banner-slide");
        let index = 0;

        function showSlide() {
            slides.forEach((slide) => slide.classList.remove("active"));
            slides[index].classList.add("active");
            index = (index + 1) % slides.length;
        }
        showSlide();
        setInterval(showSlide, 3000);

        // Counter Animation
        function animateCounter(id, target) {
            let count = 0;
            let increment = Math.ceil(target / 200);
            let interval = setInterval(() => {
                count += increment;
                if (count >= target) {
                    count = target;
                    clearInterval(interval);
                }
                document.getElementById(id).innerText = count;
            }, 1000);
        }
        animateCounter('items-count', <?php echo $items_count; ?>);
        animateCounter('users-count', <?php echo $users_count; ?>);
        animateCounter('categories-count', <?php echo $categories_count; ?>);

        // Testimonials auto-scroll
        const slider = document.querySelector('.testimonials-slider');
        let scrollAmount = 0;

        function autoScroll() {
            scrollAmount += 1;
            if (scrollAmount >= slider.scrollWidth - slider.clientWidth) {
                scrollAmount = 0;
            }
            slider.scrollTo({
                left: scrollAmount,
                behavior: 'smooth'
            });
        }
        setInterval(autoScroll, 50);

    </script>

</body>

</html>