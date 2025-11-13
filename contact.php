<?php
session_start();
include "backend/db.php"; 

$result = $conn->query("SELECT * FROM movies ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineVerse | Contact Us</title>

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
            /* ✅ removes underline */
        }

        .login-btn:hover {
            background: #e63e3e;
        }

        /*  Contact Section */
        .contact-page {
            padding: 150px 80px 80px;
            min-height: 100vh;
            color: #fff;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .contact-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: #ff4d4d;
            margin-bottom: 10px;
        }

        .contact-header p {
            font-size: 1.1rem;
            color: #ccc;
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: auto;
        }

        .contact-form,
        .contact-info {
            background: #1a1d2e;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 0 20px rgba(255, 77, 77, 0.1);
            border: 1px solid rgba(255, 77, 77, 0.2);
        }

        .contact-form h2,
        .contact-info h2 {
            font-size: 1.5rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ff4d4d;
        }

        .contact-form label {
            display: block;
            font-size: 0.95rem;
            margin: 10px 0 5px;
            color: #ccc;
        }

        .contact-form input,
        .contact-form select,
        .contact-form textarea {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 8px;
            background: #26293b;
            color: #fff;
            font-size: 1rem;
            outline: none;
        }

        .contact-form textarea {
            height: 120px;
            resize: none;
        }

        .contact-form button {
            margin-top: 25px;
            background: #ff4d4d;
            color: #fff;
            border: none;
            padding: 14px 30px;
            border-radius: 25px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-weight: 600;
        }

        .contact-form button:hover {
            background: #e63e3e;
            transform: translateY(-2px);
        }

        .contact-info ul {
            list-style: none;
            margin-top: 20px;
        }

        .contact-info li {
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            font-size: 0.95rem;
            color: #ccc;
        }

        .contact-info li i {
            font-size: 1.2rem;
            color: #ff4d4d;
        }

        .urgent-box {
            background: rgba(255, 76, 76, 0.1);
            border: 1px solid rgba(255, 76, 76, 0.3);
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
            color: #ffc107;
        }

        .urgent-box strong {
            display: block;
            color: #fff;
            margin-bottom: 8px;
        }

        /* Footer */
        .footer {
            background: #0b0b0b;
            color: #ddd;
            padding: 60px 80px 20px;
            border-top: 2px solid #e50914;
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
            <li><a href="about.php">About</a></li>
            <li class="active"><a href="contact.php">Contact</a><span class="dot"></span></li>
        </ul>
        <?php if (isset($_SESSION['user_name'])): ?>
      <a href="profile.php" class="login-btn">
        <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
      </a>
    <?php else: ?>
      <a href="log.html" class="login-btn"><i class="fas fa-user"></i> Login</a>
    <?php endif; ?>
    </nav>

    <!-- Contact Section -->
    <section class="contact-page">
        <div class="contact-header">
            <h1>Contact<span style="color:#fff;">Us</span></h1>
            <p>Have questions about movie bookings or special events? Our team is here to help you!</p>
        </div>

        <div class="contact-container">
            <!-- Left: Form -->
            <div class="contact-form">
                <h2><i class="fa-solid fa-ticket"></i> Booking Support</h2>
                <form>
                    <label>Full Name *</label>
                    <input type="text" placeholder="Your name" required>

                    <label>Email Address *</label>
                    <input type="email" placeholder="your.email@example.com" required>

                    <label>Phone Number *</label>
                    <input type="tel" placeholder="Your phone number" required>

                    <label>Subject *</label>
                    <select required>
                        <option>Select a subject</option>
                        <option>Booking Issue</option>
                        <option>Payment Inquiry</option>
                        <option>Refund Request</option>
                        <option>Other</option>
                    </select>

                    <label>Message *</label>
                    <textarea placeholder="Please describe your inquiry in detail..." required></textarea>

                    <button type="submit">SUBMIT <i class="fa-solid fa-paper-plane"></i></button>
                </form>
            </div>

            <!-- Right: Info -->
            <div class="contact-info">
                <h2><i class="fa-solid fa-video"></i> Cinema Info</h2>
                <ul>
                    <li><i class="fa-solid fa-phone"></i>
                        <div><strong>Booking Hotline</strong><br>+91 8299431275</div>
                    </li>
                    <li><i class="fa-solid fa-envelope"></i>
                        <div><strong>Email Address</strong><br>bookings@muzzi.com<br>support@muzzi.com</div>
                    </li>
                    <li><i class="fa-solid fa-location-dot"></i>
                        <div><strong>Main Theater Location</strong><br>123 Cinema Street, Film City, Mumbai, FC
                            400001<br>+10 other
                            locations across the city</div>
                    </li>
                </ul>

                <div class="urgent-box">
                    <strong>Urgent Show-Related Issues</strong>
                    For sound, projection, or screening issues, contact:
                    <div style="margin-top:8px; font-weight:600; color:#ffca28;">HOTLINE: +91 8299431275</div>
                    <small style="color:#aaa;">Available during showtimes</small>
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