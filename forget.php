<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reset Password</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="forget.css" />
</head>
<body>
<script src="forget.js"></script>
<header class="navbar">
  <div class="logo">
    <img src="ChatGPT Image Jul 8, 2025, 09_13_43 AM.png" alt="Train Logo" />
    <h2>Red Feri</h2>
  </div>
  <div class="hamburger" onclick="toggleMenu()">☰</div>
  <nav class="nav-links" id="navMenu">
    <a href="/index.php">Home</a>
    <a href="/login.php">Login</a>
    <a href="/registr.php">Registration</a>
    <a href="/serch.php">Search a Train</a>
    <a href="/login.php">Book a Train</a>
    <a href="faq.php">FAQ</a>
  </nav>
</header>
<section class="gradient-bg">
  <div class="reset-container">
    <h1>Reset Password</h1>
    <form action="reset_action.php" method="post">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required placeholder="Enter your registered email" />

      <label for="otp">OTP:</label>
      <input type="number" id="otp" name="otp" required placeholder="Enter OTP sent to your email" />

      <label for="password">New Password:</label>
      <input type="password" id="password" name="password" required placeholder="Enter new password" />

      <label for="cpassword">Confirm Password:</label>
      <input type="password" id="cpassword" name="cpassword" required placeholder="Confirm new password" />

      <button type="submit">Reset Password</button>
    </form>
  </div>
</section>
<footer>
  <h2>Contact Us</h2>
  <ul>
    <li>Email: thummarayush05@gmail.com</li>
    <li>Phone: 9712470133 (10:30 AM to 6:00 PM)</li>
    <li>Address: Anand, Gujarat, India</li>
  </ul>
  <p>&copy; 2025 Red Feri</p>
</footer>

</body>
</html>
