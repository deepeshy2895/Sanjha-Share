<?php
session_start();
include '../db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$total_sponsors = $conn->query("SELECT COUNT(*) as total FROM sponsors")->fetch_assoc()['total'];
$total_items = $conn->query("SELECT COUNT(*) as total FROM items")->fetch_assoc()['total'];
$total_subscribers = $conn->query("SELECT COUNT(*) as total FROM newsletter_subscribers")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Sanjha Share</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; margin:0; background: #f4f6f9; }
        header {
            background: #2c3e50;
            color: #fff;
            display:flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        header h2 { margin:0; font-size: 24px; }
        .logout {
            padding: 8px 15px;
            background: #e74c3c;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; }
        .stats { display:flex; gap:20px; margin-bottom:30px; flex-wrap:wrap; }
        .stat-card {
            flex: 1;
            min-width: 200px;
            background:#fff;
            padding:20px;
            border-radius:8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align:center;
        }
        .stat-card h3 { margin:0; font-size:28px; color:#27ae60; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom:30px;
            background:#fff;
            border-radius:8px;
            overflow:hidden;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }
        th, td { padding:10px; text-align:left; border-bottom:1px solid #ddd; }
        th { background:#27ae60; color:#fff; }
        table tr:nth-child(even) { background:#f9f9f9; }
        a.delete-btn { color:red; text-decoration:none; font-weight:bold; }
        a.delete-btn:hover { text-decoration:underline; }
        h2.section-title { color:#2c3e50; margin-bottom:10px; margin-top:30px; }
    </style>
</head>
<body>

<header>
    <h2>Admin Panel</h2>
    <form method="POST" action="admin_logout.php" style="margin:0;">
        <button type="submit" class="logout">Logout</button>
    </form>
</header>

<div class="container">

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $total_users; ?></h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_sponsors; ?></h3>
            <p>Total Sponsors</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_items; ?></h3>
            <p>Total Items Donated</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_subscribers; ?></h3>
            <p>Total Subscribers</p>
        </div>
    </div>

    <!-- Users Table -->
    <h2 class="section-title">Registered Users</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Bio</th>
            <th>Action</th>
        </tr>
        <?php
        $users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
        while($user = $users->fetch_assoc()) {
            echo "<tr>
                <td>{$user['id']}</td>
                <td>{$user['name']}</td>
                <td>{$user['email']}</td>
                <td>{$user['contact_info']}</td>
                <td>{$user['bio']}</td>
                <td><a href='delete_user.php?id={$user['id']}' onclick='return confirm(\"Are you sure?\")' class='delete-btn'>Delete</a></td>
            </tr>";
        }
        ?>
    </table>

    <!-- Sponsors Table -->
    <h2 class="section-title">Sponsors</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Type</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php
        $sponsors = $conn->query("SELECT * FROM sponsors ORDER BY created_at DESC");
        while($sponsor = $sponsors->fetch_assoc()) {
            echo "<tr>
                <td>{$sponsor['id']}</td>
                <td>{$sponsor['name']}</td>
                <td>{$sponsor['email']}</td>
                <td>{$sponsor['phone']}</td>
                <td>{$sponsor['sponsor_type']}</td>
                <td>{$sponsor['message']}</td>
                <td>{$sponsor['created_at']}</td>
                <td><a href='delete_sponsor.php?id={$sponsor['id']}' onclick='return confirm(\"Are you sure?\")' class='delete-btn'>Delete</a></td>
            </tr>";
        }
        ?>
    </table>

    <!-- Subscribers Table -->
    <h2 class="section-title">Newsletter Subscribers</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Subscribed At</th>
            <th>Action</th>
        </tr>
        <?php
        $subs = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
        while($sub = $subs->fetch_assoc()) {
            echo "<tr>
                <td>{$sub['id']}</td>
                <td>{$sub['email']}</td>
                <td>{$sub['subscribed_at']}</td>
                <td><a href='delete_subscriber.php?id={$sub['id']}' onclick='return confirm(\"Are you sure?\")' class='delete-btn'>Delete</a></td>
            </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
