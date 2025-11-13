<?php
session_start();
include "backend/db.php"; 

$result = $conn->query("SELECT * FROM movies ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CineVerse | About Us</title>

    <!-- Fonts & Icons -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to bottom right, #0a0a16, #141727);
            color: #fff;
            overflow-x: hidden;
        }

        /* Navbar */
        nav {
            width: 90%;
            margin: 20px auto;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 10px;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(12px);
            border-radius: 50px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 600;
            color: #ff4d4d;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 40px;
            list-style: none;
        }

        .nav-links li {
            position: relative;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #ff4d4d;
        }

        .nav-links li.active {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 18px;
            border-radius: 25px;
        }

        .nav-links li.active a {
            color: #fff;
            font-weight: 600;
        }

        .nav-links li.active .dot {
            position: absolute;
            top: 50%;
            right: -10px;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            background: #ff4d4d;
            border-radius: 50%;
        }

        /* Login Button */
        .login-btn {
            background: #ff4d4d;
            border: none;
            color: #fff;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 500;
            cursor: pointer;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.3s ease;
            text-decoration: none;
            
        }

        .login-btn:hover {
            background: #e63e3e;
        }


        /* About Section */
        .about-section {
            padding: 150px 80px 100px;
            text-align: center;
        }

        .about-section h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: #ff4d4d;
            margin-bottom: 25px;
        }

        .about-section p {
            font-size: 1.1rem;
            color: #ddd;
            max-width: 900px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .about-highlights {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px;
            margin-top: 70px;
        }

        .highlight-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            width: 300px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .highlight-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(255, 60, 60, 0.3);
        }

        .highlight-card i {
            color: #ff4d4d;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .highlight-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .highlight-card p {
            font-size: 0.95rem;
            color: #ccc;
            line-height: 1.6;
        }

        /*  Team Section */
        .team-section {
            margin-top: 100px;
            text-align: center;
        }

        .team-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: #ff4d4d;
        }

        .team-members {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .team-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 20px;
            width: 250px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .team-card:hover {
            transform: translateY(-10px);
        }

        .team-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ff4d4d;
            margin-bottom: 15px;
        }

        .team-card h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: #fff;
        }

        .team-card p {
            font-size: 0.9rem;
            color: #aaa;
        }

        /*  Footer */
        .footer {
            background: #0b0b0b;
            color: #ddd;
            padding: 60px 80px 20px;
            border-top: 2px solid #e50914;
            position: relative;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 50px;
        }

        .footer-section h2.logo {
            color: #fff;
            font-size: 28px;
            font-weight: 700;
        }

        .footer-section h2 i {
            color: #e50914;
            margin-right: 10px;
        }

        .footer-section p {
            margin-top: 10px;
            color: #ccc;
            max-width: 280px;
            line-height: 1.6;
        }

        .footer-section h3 {
            color: #e50914;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 8px;
        }

        .footer-section ul li a {
            color: #bfbfbf;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: #e50914;
        }

        .socials a {
            display: inline-block;
            color: #fff;
            border: 1px solid #333;
            border-radius: 50%;
            padding: 10px;
            margin: 10px 10px 0 0;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .socials a:hover {
            background: #e50914;
            border-color: #e50914;
        }

        .footer-bottom {
            border-top: 1px solid #222;
            margin-top: 30px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .scroll-top {
            position: fixed;
            bottom: 20px;
            right: 30px;
            background: #e50914;
            border: none;
            border-radius: 50%;
            color: #fff;
            width: 55px;
            height: 55px;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .scroll-top:hover {
            background: #ff0a16;
        }


        /* Footer */
        .footer {
            background: #0b0b0b;
            color: #ddd;
            padding: 60px 80px 20px;
            border-top: 2px solid #e50914;
            font-family: 'Poppins', sans-serif;
            position: relative;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 50px;
        }

        .footer-section h2.logo {
            color: #fff;
            font-size: 28px;
            font-weight: 700;
        }

        .footer-section h2 i {
            color: #e50914;
            margin-right: 10px;
        }

        .footer-section p {
            margin-top: 10px;
            color: #ccc;
            max-width: 280px;
            line-height: 1.6;
        }

        .footer-section h3 {
            color: #e50914;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 8px;
        }

        .footer-section ul li a {
            color: #bfbfbf;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover,
        .footer-section ul li a.active {
            color: #e50914;
        }

        .socials a {
            display: inline-block;
            color: #fff;
            border: 1px solid #333;
            border-radius: 50%;
            padding: 10px;
            margin: 10px 10px 0 0;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .socials a:hover {
            background: #e50914;
            border-color: #e50914;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            color: #bfbfbf;
        }

        .contact-item i {
            color: #e50914;
            font-size: 16px;
            margin-right: 10px;
            border: 1px solid #e50914;
            border-radius: 10px;
            padding: 8px;
        }

        .footer-bottom {
            border-top: 1px solid #222;
            margin-top: 30px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .footer-links a {
            margin-left: 15px;
            color: #bfbfbf;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #e50914;
        }

        .scroll-top {
            position: fixed;
            bottom: 20px;
            right: 30px;
            background: #e50914;
            border: none;
            border-radius: 50%;
            color: #fff;
            width: 55px;
            height: 55px;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .scroll-top:hover {
            background: #ff0a16;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav>
        <div class="logo"><i class="fas fa-film"></i>Muzzi Ticket</div>
        <ul class="nav-links">
            <li><a href="front.php">Home</a></li>
            <li><a href="movie.php">Movies</a></li>
            <li><a href="bookings.php">Bookings</a></li>
            <li class="active">
                <a href="about.php">About Us</a>
                <span class="dot"></span>
            </li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
        <?php if (isset($_SESSION['user_name'])): ?>
      <a href="profile.php" class="login-btn">
        <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
      </a>
    <?php else: ?>
      <a href="log.html" class="login-btn"><i class="fas fa-user"></i> Login</a>
    <?php endif; ?>
    </nav>

    <!-- About Section -->
    <section class="about-section">
        <h1>About Muzzi Ticket</h1>
        <p>
        <strong>Muzii Tickets, </strong> was created with a simple vision — to make moviegoing seamless, exciting, and accessible for everyone. From thrilling blockbusters to independent masterpieces, we connect movie lovers with unforgettable big-screen experiences.
With a user-friendly platform, real-time booking, and exclusive offers, Muzii Tickets brings convenience and entertainment together like never before. We’re not just about tickets — we’re about creating moments, supporting cinemas, and making every seat count in your journey through stories.
        </p>

        <div class="about-highlights">
            <div class="highlight-card">
                <i class="fa-solid fa-clapperboard"></i>
                <h3>Movie Discovery</h3>
                <p>Explore trending, classic, and upcoming films all in one place. We curate movie collections tailored
                    to your interests.</p>
            </div>
            <div class="highlight-card">
                <i class="fa-solid fa-ticket"></i>
                <h3>Easy Booking</h3>
                <p>Book your tickets in just a few clicks with a smooth, secure, and fast movie booking experience.</p>
            </div>
            <div class="highlight-card">
                <i class="fa-solid fa-star"></i>
                <h3>Exclusive Access</h3>
                <p>Get early access to trailers, premieres, and behind-the-scenes features before anyone else.</p>
            </div>
        </div>

        <div class="team-section">
            <h2>Meet Our Team</h2>
            <div class="team-members">
                <div class="team-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHIJKzFhtky7CmgSFaCtjl-fvojjGlxNAousH3Ki86n0rg9TkrTxnJBbVvuluEfdAoLXv0P4HhfTfE1-4UV62xkg8bkjHEcion1ksYoA&s=10" alt="Founder">
                    <h4>Kiwi</h4>
                    <p>Founder & Developer</p>
                </div>
                <div class="team-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQcYDTMgTEmHtnZCha9ShTTo02AU1-kkFWKI9PYfd-nO_1dalzvX7GQ79mNTDwh_gG-7fw&usqp=CAU" alt="Designer">
                    <h4>squirtle</h4>
                    <p>Lead UI/UX Designer</p>
                </div>
                <div class="team-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROqjwu6euZ7Y-4S8n_ERj8p9DciT5oCoZvb4iKHqxp4vlzaRe3cEUXQ7-iEhowf3WGyyUuLhxaP4Nh_Hes-oaQ1LP_toPEGqhcZjNyYs63&s=10" alt="Manager">
                    <h4>Doremon</h4>
                    <p>Marketing Manager</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
      <footer class="footer">
    <div class="footer-content">
      <div class="footer-section about">
        <h2 class="logo"><i class="fa-solid fa-clapperboard"></i> MUZZI<span>TICKET</span></h2>
        <p>Experience the darker edge of cinema — dive into the latest movies, in-depth reviews, and exclusive behind-the-scenes content.</p>
        <div class="socials">
          <a href="https://www.facebook.com"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://x.com"><i class="fa-brands fa-twitter"></i></a>
          <a href="https://www.instagram.com"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://www.youtube.com"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>

           <div class="footer-section explore">
        <h3>Explore</h3>
        <ul>
          <li><a href="front.php">Home</a></li>
          <li><a href="movie.php">Movies</a></li>
          <li><a href="bookings.php">Bookings</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

            <div class="footer-section genres">
                <h3>Genres</h3>
                <ul>
                    <li><a href="#">Horror</a></li>
                    <li><a href="#">Thriller</a></li>
                    <li><a href="#">Action</a></li>
                    <li><a href="#">Drama</a></li>
                    <li><a href="#">Comedy</a></li>
                </ul>
            </div>

            <div class="footer-section contact">
        <h3>Contact Us</h3>
        <div class="contact-item"><i class="fa-solid fa-envelope"></i>
          <p>contact@muzzitickets.com</p>
        </div>
        <div class="contact-item"><i class="fa-solid fa-phone"></i>
          <p>+91 8299431275</p>
        </div>
        <div class="contact-item"><i class="fa-solid fa-location-dot"></i>
          <p>Pune, India</p>
        </div>
      </div>
    </div>


        <div class="footer-bottom">
      <p>Designed by <strong>Muzzi Tickets</strong></p>
      <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Cookie Policy</a>
      </div>
      <button class="scroll-top"><i class="fa-solid fa-arrow-up"></i></button>
    </div>
  </footer>
</body>

</html>