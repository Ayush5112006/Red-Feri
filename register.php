<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';
$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "user";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

$name = $email = $phone = $dob = $gender = $password = $confirm_password = "";
$errors = [];
$showOtpForm = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['otp'])) {
        $enteredOtp = trim($_POST['otp'] ?? "");

        if ($enteredOtp == ($_SESSION['pending_user']['otp'] ?? "")) {
            $user = $_SESSION['pending_user'];
            $stmt = $conn->prepare("INSERT INTO ayus (name, email, phone, password, gender, dob) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                "ssssss",
                $user['name'],
                $user['email'],
                $user['phone'],
                $user['password'], 
                $user['gender'],
                $user['dob']
            );
            if ($stmt->execute()) {
               $file = "registrations.txt";
            $data = "Name: {$user['name']} | Email: {$user['email']} | Phone: {$user['phone']} | Gender: {$user['gender']} | DOB: {$user['dob']} | Password: {$user['password']}" . PHP_EOL;
            file_put_contents($file, $data, FILE_APPEND | LOCK_EX);
                unset($_SESSION['pending_user']);
                $_SESSION['success'] = "✅ Registration successful! You can now log in.";
                header("Location: login.php");
                exit;
            } else {
                $errors['general'] = "❌ Database error: " . $conn->error;
                $showOtpForm = true;
            }
            $stmt->close();
        } else {
            $errors['otp'] = "❌ Invalid OTP. Please try again.";
            $showOtpForm = true;
        }
    }
    else {
        $name   = trim($_POST["myName"] ?? "");
        $email  = trim($_POST["myEmail"] ?? "");
        $phone  = trim($_POST["myPhone"] ?? "");
        $password = trim($_POST["myPassword"] ?? "");
        $confirm_password = trim($_POST["myConfirmPassword"] ?? "");
        $dob = trim($_POST["dob"] ?? "");
        $gender = trim($_POST["myGender"] ?? "");
        if (!$name) $errors['name'] = "Please enter your full name.";
        if (!$email) $errors['email'] = "Please enter your email.";
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Invalid email.";
        if (!$phone) $errors['phone'] = "Please enter your phone.";
        elseif (!preg_match('/^[0-9]{10}$/', $phone)) $errors['phone'] = "Phone must be 10 digits.";
        if (!$password) $errors['password'] = "Please enter a password.";
        elseif (strlen($password) < 6) $errors['password'] = "Password must be at least 6 characters.";
        if ($password !== $confirm_password) $errors['confirm_password'] = "Passwords do not match.";
        if (!$dob) $errors['dob'] = "Please enter your date of birth.";
        if (!$gender) $errors['gender'] = "Please select gender.";

        if (!$errors) {
            $otp = rand(100000, 999999);
            $_SESSION['pending_user'] = [
                "name" => $name,
                "email" => $email,
                "phone" => $phone,
                "gender" => $gender,
                "dob" => $dob,
                "otp" => $otp,
                "password" => $password
           ];
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'dsa06112006@gmail.com';   // change
                $mail->Password   = 'liaoduxyiivrzlya';     // change
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('dsa06112006@gmail.com', 'Red Feri Train Booking');
                $mail->addAddress($email, $name);

                $mail->isHTML(true);
                $mail->Subject = "Your OTP for Registration";
                $mail->Body    = "Hello $name,<br><br>Your OTP is: <b>$otp</b>";

                $mail->send();
                $showOtpForm = true;
            } catch (Exception $e) {
                $errors['general'] = "Mailer Error: " . $mail->ErrorInfo;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Red Feri Train Booking - Registration</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="login.css" />
</head>
<body>
  <header class="navbar">
    <div class="logo">
      <img src="ChatGPT Image Jul 8, 2025, 09_13_43 AM.png" alt="Logo" />
      <h2>Red Feri</h2>
    </div>
    <div class="hamburger" id="hamburger" onclick="toggleMobileMenu()">☰</div>
    <nav class="nav-links" id="navMenu">
      <a href="index.php">Home</a>
      <a href="login.php">Login</a>
      <a href="register.php" class="active">Registration</a>
      <a href="serch.php">Search a Train</a>
      <a href="login.php">Book a Train</a>
      <a href="faq.php">FAQ</a>
    </nav>
  </header>
<br>
<br>
<br>
<br>
  <div class="hero">
    <h2>User Registration</h2>

    <?php if (!empty($_SESSION['success'])): ?>
      <div class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors['general'])): ?>
      <div class="error"><?php echo $errors['general']; ?></div>
    <?php endif; ?>

    <?php if ($showOtpForm): ?>
      <form method="post">
        <label for="otp">Enter OTP (sent to your email):</label>
        <input type="text" name="otp" id="otp" required />
        <div class="error"><?php echo $errors['otp'] ?? ''; ?></div>
        <button type="submit">Verify OTP</button>
      </form>
    <?php else: ?>
      <form method="post">
        <label for="name">Full Name:</label>
        <input type="text" name="myName" id="name" value="<?php echo htmlspecialchars($name); ?>" />
        <div class="error"><?php echo $errors['name'] ?? ''; ?></div>

        <label for="email">Email:</label>
        <input type="email" name="myEmail" id="email" value="<?php echo htmlspecialchars($email); ?>" />
        <div class="error"><?php echo $errors['email'] ?? ''; ?></div>

        <label for="phone">Phone:</label>
        <input type="tel" name="myPhone" id="phone" value="<?php echo htmlspecialchars($phone); ?>" />
        <div class="error"><?php echo $errors['phone'] ?? ''; ?></div>

        <label for="myPassword">Password:</label>
        <input type="password" name="myPassword" id="myPassword" />
        <div class="error"><?php echo $errors['password'] ?? ''; ?></div>

        <label for="myConfirmPassword">Confirm Password:</label>
        <input type="password" name="myConfirmPassword" id="myConfirmPassword" />
        <div class="error"><?php echo $errors['confirm_password'] ?? ''; ?></div>
        <label for="dob">Date of Birth:</label>
        <input type="date" name="dob" id="dob"></label>

        <label >Gender:</label>
        <div class="gender-options">
          <label><input type="radio" name="myGender" value="Male" <?php if($gender=="Male") echo "checked"; ?> /> Male</label>
          <label><input type="radio" name="myGender" value="Female" <?php if($gender=="Female") echo "checked"; ?> /> Female</label>
          <label><input type="radio" name="myGender" value="Other" <?php if($gender=="Other") echo "checked"; ?> /> Other</label>
        </div>
        <div class="error"><?php echo $errors['gender'] ?? ''; ?></div>

        <button type="submit">Submit</button>
      </form>
    <?php endif; ?>
  </div>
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
    function toggleMobileMenu() {
      const nav = document.getElementById("navMenu");
      nav.classList.toggle("active");
    }
    document.addEventListener('click', function(e) {
      const nav = document.getElementById('navMenu');
      const hamburger = document.getElementById('hamburger');
      if (!nav.contains(e.target) && !hamburger.contains(e.target)) {
        nav.classList.remove('active');
      }
    });
  </script>
</body>
</html>
