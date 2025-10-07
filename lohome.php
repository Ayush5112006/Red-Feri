<?php
session_start();
if (isset($_SESSION['user_email'])) {
    $user_email = $_SESSION['user_email'];
} elseif (isset($_COOKIE['user_email'])) {
    $user_email = $_COOKIE['user_email'];
    $_SESSION['user_email'] = $user_email; 
} else {
    header("Location: login.php"); 
    exit;
}
if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("user_email", "", time() - 3600, "/"); 
    header("Location: login.php");
    exit;
}
$profile_char = strtoupper(substr($user_email, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Train Booking Home</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="lohome.css" />
  <style>
    .profile-circle {
      width: 40px;
      height: 40px;
      background: #ff4500;
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 18px;
      margin-left: 15px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <img src="/ChatGPT Image Jul 8, 2025, 09_13_43 AM.png" alt="Train Logo">
      <h2>Red Feri</h2>
    </div>
    <div class="profile-circle" title="<?php echo htmlspecialchars($user_email); ?>">
      <?php echo $profile_char; ?>
    </div>
    <div class="hamburger" onclick="toggleMenu()">☰</div>
    <nav class="nav-links" id="navMenu">
      <a href="/lohome.php">Home</a>
      <a href="/mybook.php">My Booking</a>
      <a href="/booksre.php">Search a Train</a>
      <a href="/booksre.php">Book a Train</a>
      <a href="?logout=true">Logout</a> 
      <a href="faq.php">FAQ</a>
    </nav>
  </header>
  <section class="hero">
    <h1>Welcome to Train Booking System</h1>
    <p>Book a train for a comfortable journey</p>
    <button onclick="location.href='booksre.php'">Book a Train Ticket</button>
  </section>
<br>
<br>
  <footer>
    <h2>Contact Us</h2>
    <ul>
      <li>Email: thummarayush05@gmail.com</li>
      <li>Phone: 9712470133 (10:30 AM to 6:00 PM)</li>
      <li>Address: Anand, Gujarat, India</li>
    </ul>
    <p>&copy; 2025 Red Feri</p>
  </footer>
  <script>
    function toggleMenu() {
      document.getElementById("navMenu").classList.toggle("active");
    }
    document.addEventListener("click", function (e) {
      const nav = document.getElementById("navMenu");
      const burger = document.querySelector(".hamburger");
      if (!nav.contains(e.target) && !burger.contains(e.target)) {
        nav.classList.remove("active");
      }
    });
  </script>
</body>
</html>
