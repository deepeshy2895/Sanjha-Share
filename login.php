<?php 
include 'db.php'; 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - SanjhaShare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
      .success {
          color: green;
          text-align: center;
          margin-bottom: 15px;
          transition: opacity 0.5s ease;
      }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
      <div class="container header-container">
          <h1>SanjhaShare</h1>
          <nav>
              <a href="index.php">Home</a>
              <a href="register.php">Register</a>
          </nav>
      </div>
  </header>

  <!-- Login Form -->
  <section class="form-section">
      <div class="container form-container">
          <h2>Login</h2>

          <?php
          // Show success message if redirected after registration
          if (isset($_GET['registered']) && $_GET['registered'] == 1) {
              echo "<p class='success' id='successMsg'>Registration successful! Please login.</p>";
          }

          if (isset($_POST['login'])) {
              $email = $_POST['email'];
              $password = $_POST['password'];

              $sql = "SELECT * FROM users WHERE email='$email'";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                  $user = $result->fetch_assoc();
                  if (password_verify($password, $user['password'])) {
                      $_SESSION['user_id'] = $user['id'];
                      $_SESSION['user_name'] = $user['name'];
                      header("Location: index.php");
                      exit();
                  } else {
                      echo "<p class='error'>Invalid password</p>";
                  }
              } else {
                  echo "<p class='error'>No user found with this email</p>";
              }
          }
          ?>

          <form action="login.php" method="POST">
              <input type="email" name="email" placeholder="Email" required>
              <input type="password" name="password" placeholder="Password" required>
              <button type="submit" name="login">Login</button>
          </form>
          <p class="note">Don't have an account? <a href="register.php">Register here</a></p>
      </div>
  </section>

  <!-- Footer -->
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
      // Auto-hide success message after 3 seconds
      const successMsg = document.getElementById('successMsg');
      if (successMsg) {
          setTimeout(() => {
              successMsg.style.opacity = '0';
              setTimeout(() => successMsg.remove(), 500); // remove element after fade-out
          }, 3000);
      }
  </script>
</body>
</html>
