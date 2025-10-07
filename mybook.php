<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Bookings</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="mybook.css" />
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
    <h1>My Bookings</h1>

    <div class="booking">
      <h3>Nadiyad to Anand</h3>
      <p>Time: 10:30 &nbsp;&nbsp;|&nbsp;&nbsp; Date: 24/06/2025</p>
    </div>

    <div class="booking">
      <h3>Nadiyad to Anand</h3>
      <p>Time: 12:30 &nbsp;&nbsp;|&nbsp;&nbsp; Date: 20/06/2025</p>
    </div>

    <div class="booking">
      <h3>Nadiyad to Anand</h3>
      <p>Time: 14:30 &nbsp;&nbsp;|&nbsp;&nbsp; Date: 10/06/2025</p>
    </div>

    <div class="booking">
      <h3>Nadiyad to Anand</h3>
      <p>Time: 16:30 &nbsp;&nbsp;|&nbsp;&nbsp; Date: 08/06/2025</p>
    </div>

    <div class="booking">
      <h3>Nadiyad to Anand</h3>
      <p>Time: 22:30 &nbsp;&nbsp;|&nbsp;&nbsp; Date: 24/05/2025</p>
    </div>

    <p class="note">Book a train for a comfortable journey</p>
    <button onclick="location.href='booksre.php'">Book a Train</button>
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
