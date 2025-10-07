<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Payment Page</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="payment.css" />
</head>
<body>

  <header class="navbar">
    <div class="logo">
      <img src="/ChatGPT Image Jul 8, 2025, 09_13_43 AM.png" alt="Train Logo" />
      <h2>Red Feri</h2>
    </div>
    <div class="hamburger" onclick="toggleMenu()">☰</div>

    <nav class="nav-links" id="navMenu">
      <a href="/lohome.php">Home</a>
      <a href="/mybook.php">My Booking</a>
      <a href="/booksre.php">Search a Train</a>
      <a href="/booksre.php">Book a Train</a>
      <a href="/index.php">Logout</a>
      <a href="faq.php">FAQ</a>
    </nav>
  </header>

  <section class="hero">
    <h1>Payment Details</h1>
    <form action="bookincon.php" method="post" class="payment-form">
      <div class="form-group">
        <label for="name">Full Name on Card:</label>
        <input type="text" id="name" name="name" required />
      </div>

      <div class="form-group">
        <label for="card">Card Number:</label>
        <input type="text" id="card" name="card" maxlength="16" required />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="expiry">Expiry Date:</label>
          <input type="month" id="expiry" name="expiry" required />
        </div>
        <div class="form-group">
          <label for="cvv">CVV:</label>
          <input type="password" id="cvv" name="cvv" maxlength="4" required />
        </div>
      </div>

      <div class="form-group">
        <label for="upi">Or Pay via UPI:</label>
        <input type="text" id="upi" name="upi" placeholder="example@upi" />
      </div>

      <button type="submit">Pay Now</button>
    </form>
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
  <script src="payment.js"></script>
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
