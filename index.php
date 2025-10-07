<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Red Feri Train Booking</title>
  <link rel="icon" href="fotor-20250721132616.png" type="image/png">
  <link rel="stylesheet" href="index.css" />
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
      <a href="register.php">Registration</a>
      <a href="serch.php">Search a Train</a>
      <a href="login.php">Book a Train</a>
      <a href="faq.php">FAQ</a>
      
    </nav>
  </header>
  <section class="hero">
    <h1>Welcome to Train Booking System</h1>
    <p>Book your train for a comfortable journey</p>
    <button onclick="location.href='register.php'">Apply as New User</button>
  </section>
  <div class="image-gallery">
      <div id="slider">
    <img src="/file_2025-07-22_05.35.35.png" class="slide" style="display:block;">
    <img src="file_2025-07-22_05.38.14.png" class="slide">
    <img src="file_2025-07-22_05.40.37.png" class="slide">
    <button id="prev">❮</button>
    <button id="next">❯</button>
  </div>
    </div>
<br>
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
    }
  );let currentSlide = 0;
    const slides = document.querySelectorAll(".slide");

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.style.display = i === index ? "block" : "none";
      });
    }

    document.getElementById("next").onclick = () => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    };

    document.getElementById("prev").onclick = () => {
      currentSlide = (currentSlide - 1 + slides.length) % slides.length;
      showSlide(currentSlide);
    };
  </script>

</body>
</html>
