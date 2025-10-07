<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Book a Train</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="booksre.css" />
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
  <div class="hero">
    <h1>Book a Train</h1>

    <form action="action.php" class="booking-form">
      <div class="form-group">
        <label for="from">From:</label>
        <select name="from" id="from" required>
          <option value="anand">Anand</option>
          <option value="nadiyad">Nadiyad</option>
          <option value="mumbai">Mumbai</option>
          <option value="delhi">Delhi</option>
          <option value="pune">Pune</option>
          <option value="gandhinagar">Gandhinagar</option>
        </select>
      </div>

      <div class="form-group">
        <label for="where">To:</label>
        <select name="where" id="where" required>
          <option value="anand">Anand</option>
          <option value="nadiyad">Nadiyad</option>
          <option value="mumbai">Mumbai</option>
          <option value="delhi">Delhi</option>
          <option value="pune">Pune</option>
          <option value="gandhinagar">Gandhinagar</option>
        </select>
      </div>

      <div class="form-group">
        <label for="date">Travel Date:</label>
        <input type="date" name="date" id="date" required />
      </div>

      <button onclick="location.href='payment.html'">Book a Train</button>
    </form>
  </div>
  <footer>
    <h2>Contact Us</h2>
    <ul>
      <li>Email: thummarayush05@gmail.com</li>
      <li>Phone: 9712470133 (10:30 AM to 6:00 PM)</li>
      <li>Address: Anand, Gujarat, India</li>
    </ul>
    <p>&copy; 2025 Your Name</p>
  </footer>
  <script>
    function toggleMenu() {
      document.getElementById("navMenu").classList.toggle("active");
    }

    document.addEventListener("click", function (e) {
      const nav = document.getElementById("navMenu");
      const ham = document.querySelector(".hamburger");
      if (!nav.contains(e.target) && !ham.contains(e.target)) {
        nav.classList.remove("active");
      }
    });
  </script>

</body>
</html>
