<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FAQ - Red Feri Train Booking</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="faq.css"/>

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
      <a href="registr.php">Registration</a>
      <a href="serch.php">Search a Train</a>
      <a href="login.php">Book a Train</a>
      <a href="faq.php">FAQ</a>
    </nav>
  </header>
  <section class="faq-section">
    <h1>Frequently Asked Questions</h1>

    <div class="faq-item">
      <div class="faq-question">1. How do I book a train ticket?</div>
      <div class="faq-answer">To book a train ticket, first log in to your account. Then, navigate to the "Search a Train" page, choose your train, and click on "Book Now".</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">2. I forgot my password. How do I reset it?</div>
      <div class="faq-answer">On the login page, click on "Forgot Password?" and follow the instructions to reset your password using your registered email address.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">3. Can I cancel my booking?</div>
      <div class="faq-answer">Yes, you can cancel your booking from your account dashboard under the “My Bookings” section. Refund policies may apply.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">4. How can I check train availability?</div>
      <div class="faq-answer">Use the "Search a Train" option, enter your source and destination, and the system will show available trains and seat availability.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">5. Is online payment safe on this platform?</div>
      <div class="faq-answer">Yes, we use secure payment gateways and SSL encryption to ensure your transactions are safe.</div>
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

    const questions = document.querySelectorAll('.faq-question');
    questions.forEach(q => {
      q.addEventListener('click', () => {
        q.classList.toggle('active');
      });
    });
  </script>
</body>
</html>
