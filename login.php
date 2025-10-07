<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";         
$db   = "user"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($email) || empty($password)) {
        $message = "Both fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT email, password FROM ayus WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($email, $Password);
            $stmt->fetch();
            if ($password == $Password) {
                $_SESSION['user_email'] = $email;
                setcookie("user_email", $email, time() + 3600, "/");

                header("Location: lohome.php"); 
                exit;
            } else {
                $message = "Invalid email or password.";
            }
        } else {
            $message = "No account found with this email.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Train Booking</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="login.css" />
</head>
<body>
  <div class="navbar">
    <div class="logo">
      <img src="/ChatGPT Image Jul 8, 2025, 09_13_43 AM.png" alt="Train Logo" />
      <h2>Red Feri</h2>
    </div>
    <div class="nav-links" id="navMenu">
      <a href="index.php">Home</a>
      <a href="login.php">Login</a>
      <a href="register.php">Registration</a>
      <a href="serch.php">Search a Train</a>
      <a href="login.php">Book a Train</a>
      <a href="faq.php">FAQ</a>
    </div>
  </div>

  <br><br><br>
  <div class="hero">
    <h1>Welcome Back</h1>
    <p>Please login to book your train tickets</p>

    <form class="ayush" id="loginForm" method="POST" action="">
      <?php if (!empty($message)) echo "<p style='color:red;'>$message</p>"; ?>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required />

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required />

      <div class="link-actions">
        <a href="forget.php">Forgot Password?</a>
      </div>

      <button type="submit">Login</button>
    </form>
  </div>
  <footer>
    
    <h2>Contact Us</h2>
    <ul>
      <li>Email: thummarayush05@gmail.com</li>
      <li>Phone: 9712470133 (10:30 AM to 6:00 PM)</li>
      <li>Address: Anand, Gujarat, India</li>
    </ul>
    <p>&copy; 2025 Train Booking System</p>
  </footer>
</body>
</html>
