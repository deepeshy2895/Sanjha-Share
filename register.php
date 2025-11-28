<?php
include 'db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SanjhaShare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .error,
        .success {
            text-align: center;
            margin-bottom: 15px;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        .password-requirements {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }

        .password-requirements span {
            display: block;
        }

        .password-requirements .valid {
            color: green;
        }

        .password-requirements .invalid {
            color: red;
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
                <a href="login.php">Login</a>
            </nav>
        </div>
    </header>

    <!-- Registration Form -->
    <section class="form-section">
        <div class="container form-container">
            <h2>Create Account</h2>

            <?php
            if (isset($_POST['register'])) {
                $name = $conn->real_escape_string($_POST['name']);
                $email = $conn->real_escape_string($_POST['email']);
                $password = $_POST['password'];
                $confirm_password = $_POST['confirm_password'];

                // Password validation
                $password_pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

                if (!preg_match($password_pattern, $password)) {
                    echo "<p class='error'>Password must be minimum 8 characters, include uppercase, lowercase, number, and special character.</p>";
                } elseif ($password !== $confirm_password) {
                    echo "<p class='error'>Passwords do not match.</p>";
                } else {
                    // Check if email already exists
                    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
                    if ($check->num_rows > 0) {
                        echo "<p class='error'>Email already registered!</p>";
                    } else {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $sql = "INSERT INTO users (name, email, password) VALUES ('$name','$email','$hashed_password')";
                        if ($conn->query($sql) === TRUE) {
                            // Redirect to login page with success
                            header("Location: login.php?registered=1");
                            exit();
                        } else {
                            echo "<p class='error'>Error: " . $conn->error . "</p>";
                        }
                    }
                }
            }
            ?>

            <form action="register.php" method="POST" id="registerForm">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>

                <input type="password" name="password" id="password" placeholder="Password" required>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>

                <div class="password-requirements" id="password-requirements">
                    <span id="length" class="invalid">Minimum 8 characters</span>
                    <span id="uppercase" class="invalid">At least one uppercase letter</span>
                    <span id="lowercase" class="invalid">At least one lowercase letter</span>
                    <span id="number" class="invalid">At least one number</span>
                    <span id="special" class="invalid">At least one special character (@$!%*?&)</span>
                    <span id="match" class="invalid">Passwords must match</span>
                </div>

                <button type="submit" name="register" id="registerBtn" disabled>Register</button>
            </form>
            <p class="note">Already have an account? <a href="login.php">Login here</a></p>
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
        const password = document.getElementById('password');
        const confirm_password = document.getElementById('confirm_password');
        const registerBtn = document.getElementById('registerBtn');

        const length = document.getElementById('length');
        const uppercase = document.getElementById('uppercase');
        const lowercase = document.getElementById('lowercase');
        const number = document.getElementById('number');
        const special = document.getElementById('special');
        const match = document.getElementById('match');

        function validatePassword() {
            const val = password.value;

            const isLength = val.length >= 8;
            const isUpper = /[A-Z]/.test(val);
            const isLower = /[a-z]/.test(val);
            const isNumber = /\d/.test(val);
            const isSpecial = /[@$!%*?&]/.test(val);
            const isMatch = val === confirm_password.value && val !== '';

            length.className = isLength ? 'valid' : 'invalid';
            uppercase.className = isUpper ? 'valid' : 'invalid';
            lowercase.className = isLower ? 'valid' : 'invalid';
            number.className = isNumber ? 'valid' : 'invalid';
            special.className = isSpecial ? 'valid' : 'invalid';
            match.className = isMatch ? 'valid' : 'invalid';

            registerBtn.disabled = !(isLength && isUpper && isLower && isNumber && isSpecial && isMatch);
        }

        password.addEventListener('input', validatePassword);
        confirm_password.addEventListener('input', validatePassword);
    </script>
</body>

</html>