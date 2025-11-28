<?php
include 'db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle deletion of donated item
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM items WHERE id=$delete_id AND user_id=$user_id");
    header("Location: profile.php");
    exit();
}

// Handle update of donated item
if (isset($_POST['update_item'])) {
    $item_id = intval($_POST['item_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);

    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $img_name = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $img_name);
        $conn->query("UPDATE items SET title='$title', description='$description', address='$address', image='$img_name' WHERE id=$item_id AND user_id=$user_id");
    } else {
        $conn->query("UPDATE items SET title='$title', description='$description', address='$address' WHERE id=$item_id AND user_id=$user_id");
    }

    header("Location: profile.php");
    exit();
}

// Fetch user info
$sql_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = $conn->query($sql_user);
$user = $result_user->fetch_assoc();

// Fetch user's donated items
$sql_items = "SELECT * FROM items WHERE user_id = $user_id ORDER BY created_at DESC";
$donated_items = $conn->query($sql_items);

// Fetch user's received items
$sql_received = "SELECT items.*, users.name as donor_name, users.contact_info as donor_contact 
                 FROM items 
                 JOIN users ON items.user_id = users.id 
                 WHERE items.receiver_id = $user_id 
                 ORDER BY items.created_at DESC";
$received_items = $conn->query($sql_received);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $user['name']; ?> - Profile | SanjhaShare</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        .card {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .items-section {
            padding: 20px 0;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .form-container {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .form-container img {
            border-radius: 50%;
            width: 100px;
            height: 100px;
            margin-bottom: 15px;
        }

        .form-container a,
        button {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #27ae60;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .view-claimer-btn {
            background: #8e44ad;
            margin-top: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 20px;
            width: 50%;
            position: relative;
            border-radius: 10px;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 20px;
            cursor: pointer;
            font-size: 20px;
        }

        button.download-pdf {
            background: #2980b9;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <header>
        <div class="container header-container">
            <div class="logo-title">
                <img src="./assets/sanjhasharelogo.png" alt="main-logo" style="height:50px;">
                <h3>SANJHA SHARE</h3>
            </div>
            <nav>
                <a href="index.php">Home</a>
                <a href="add.php">Donate Item</a>
                <span class="welcome">Welcome, <?php echo $user['name']; ?>!</span>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <section class="form-section">
        <div class="form-container">
            <h2>My Profile</h2>
            <img src="<?php echo !empty($user['profile_picture']) ? 'uploads/' . $user['profile_picture'] : 'assets/default-avatar.png'; ?>" alt="Profile Picture">
            <p><b>Name:</b> <?php echo $user['name']; ?></p>
            <p><b>Email:</b> <?php echo $user['email']; ?></p>
            <p><b>Contact:</b> <?php echo $user['contact_info']; ?></p>
            <p><b>Bio:</b> <?php echo $user['bio']; ?></p>
            <a href="edit_profile.php">Edit Profile</a>
        </div>
    </section>

    <section class="items-section">
        <h2 style="text-align:center; margin-bottom:20px;">My Donated Items</h2>
        <div class="container items">
            <?php
            if ($donated_items->num_rows > 0) {
                while ($item = $donated_items->fetch_assoc()) {
                    if (isset($_GET['edit']) && $_GET['edit'] == $item['id']) {
                        // Edit form
                        echo "<div class='card'>
                            <h3>Edit Item</h3>
                            <form method='POST' enctype='multipart/form-data'>
                                <input type='hidden' name='item_id' value='" . $item['id'] . "'>
                                <label>Title</label>
                                <input type='text' name='title' value='" . $item['title'] . "' required>
                                <label>Description</label>
                                <textarea name='description' required>" . $item['description'] . "</textarea>
                                <label>Address</label>
                                <input type='text' name='address' value='" . $item['address'] . "' required>
                                <label>Image (optional)</label>
                                <input type='file' name='image'>
                                <button type='submit' name='update_item'>Update Item</button>
                                <a href='profile.php' style='background:#95a5a6;'>Cancel</a>
                            </form>
                          </div>";
                    } else {
                        echo "<div class='card'>
                            <img src='uploads/" . $item['image'] . "' alt='Item Image'>
                            <h3>" . $item['title'] . "</h3>
                            <p class='category'><b>Category:</b> " . $item['category'] . "</p>
                            <p class='desc'>" . $item['description'] . "</p>
                            <p class='address'><b>Address:</b> " . $item['address'] . "</p>
                            <div style='margin-top:10px;'>
                                <a href='profile.php?edit=" . $item['id'] . "' style='padding:6px 10px; background:#2980b9; color:white; border-radius:6px; text-decoration:none; margin-right:5px;'>Edit</a>
                                <a href='profile.php?delete=" . $item['id'] . "' onclick=\"return confirm('Are you sure?');\" style='padding:6px 10px; background:#c0392b; color:white; border-radius:6px; text-decoration:none;'>Delete</a>
                            </div>";

                        // Mark as Claimed
                        if ($item['status'] == 'available') {
                            $msg_sql = "SELECT sender_id FROM messages WHERE item_id=" . $item['id'] . " ORDER BY created_at DESC LIMIT 1";
                            $msg_result = $conn->query($msg_sql);
                            if ($msg_result && $msg_result->num_rows > 0) {
                                echo "<form method='POST' action='update_status.php'>
                                    <input type='hidden' name='id' value='" . $item['id'] . "'>
                                    <button type='submit'>Mark as Claimed</button>
                                  </form>";
                            }
                        }

                        // View Claimer Info
                        if ($item['status'] === 'taken' && !empty($item['claimed_by'])) {
                            echo "<button class='view-claimer-btn' data-claimer='" . $item['claimed_by'] . "'>View Claimer Info</button>";
                        }

                        echo "</div>";
                    }
                }
            } else {
                echo "<p style='grid-column:1/-1; text-align:center;'>You haven't donated any items yet.</p>";
            }
            ?>
        </div>
    </section>

    <section class="items-section">
        <h2 style="text-align:center; margin-bottom:20px;">My Received Items</h2>
        <div class="container items">
            <?php
            if ($received_items->num_rows > 0) {
                while ($item = $received_items->fetch_assoc()) {
                    echo "<div class='card'>
                        <img src='uploads/" . $item['image'] . "' alt='Item Image'>
                        <h3>" . $item['title'] . "</h3>
                        <p class='category'><b>Category:</b> " . $item['category'] . "</p>
                        <p class='desc'>" . $item['description'] . "</p>
                        <p class='address'><b>Address:</b> " . $item['address'] . "</p>
                        <p class='contact'><b>Donor Contact:</b> " . $item['donor_contact'] . "</p>
                        <p class='donor-name'><b>Donor Name:</b> " . $item['donor_name'] . "</p>
                      </div>";
                }
            } else {
                echo "<p style='grid-column:1/-1; text-align:center;'>You haven't received any items yet.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Claimer Modal -->
    <div id="claimerModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="claimer-info"></div>
            <button id="download-pdf" class="download-pdf">Download PDF</button>
        </div>
    </div>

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
                        <li><a href="logout.php">Logout</a></li>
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
        // Handle View Claimer Info
        document.querySelectorAll('.view-claimer-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const claimerId = btn.dataset.claimer;
                const modal = document.getElementById('claimerModal');
                const infoDiv = document.getElementById('claimer-info');

                fetch('get_claimer_info.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: 'claimer_id=' + claimerId
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.error) {
                            infoDiv.innerHTML = `<p style="color:red">${data.error}</p>`;
                        } else {
                            infoDiv.innerHTML = `
                                <img src="uploads/${data.photo ? data.photo : 'placeholder.png'}" width="100">
                                <p><b>Name:</b> ${data.name}</p>
                                <p><b>Email:</b> ${data.email}</p>
                                <p><b>Contact:</b> ${data.contact}</p>
                               
                            `;
                        }
                        modal.style.display = 'block';
                    })
                    .catch(() => {
                        infoDiv.innerHTML = `<p style="color:red">Error fetching info</p>`;
                        modal.style.display = 'block';
                    });
            });
        });

        // Close modal
        document.querySelector('.close').onclick = function() {
            document.getElementById('claimerModal').style.display = 'none';
        };

        // Download PDF
        document.getElementById('download-pdf').onclick = function() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();
            const infoDiv = document.getElementById('claimer-info');

            let y = 10;
            Array.from(infoDiv.children).forEach(el => {
                if (el.tagName === 'IMG') {
                    const canvas = document.createElement('canvas');
                    canvas.width = el.width;
                    canvas.height = el.height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(el, 0, 0, el.width, el.height);
                    const imgData = canvas.toDataURL('image/png');
                    doc.addImage(imgData, 'PNG', 10, y, 50, 50);
                    y += 60;
                } else {
                    doc.text(el.innerText, 10, y);
                    y += 10;
                }
            });

            doc.save('claimer_info.pdf');
        };
    </script>
</body>

</html>