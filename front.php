<?php
session_start();
include "backend/db.php"; // Connect to database

// Fetch all movies
$result = $conn->query("SELECT * FROM movies ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Muzzi Ticket</title>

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
      background-color: #fff;
      color: #000;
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

    /* Home Button */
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

    /* Hero Section */
    .hero {
      position: relative;
      height: 100vh;
      display: flex;
      align-items: center;
      padding-left: 90px;
      color: white;
      overflow: hidden;
    }

    .hero video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
      filter: brightness(40%);
    }

    .hero-content {
      max-width: 600px;
    }

    .hero-content h1 {
      font-family: 'Playfair Display', serif;
      font-size: 4rem;
      margin-bottom: 15px;
    }

    .hero-content p {
      font-size: 1.1rem;
      line-height: 1.7;
      margin-bottom: 20px;
    }

    .rating {
      font-size: 1.1rem;
      margin-bottom: 25px;
    }

    .rating span {
      color: #ffcc00;
      font-size: 1.4rem;
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
    }

    .btn {
      padding: 13px 30px;
      border-radius: 30px;
      border: none;
      cursor: pointer;
      font-weight: 600;
      font-size: 1rem;
    }

    .book-btn {
      background: #ff4d4d;
      color: white;
    }

    .info-btn {
      background: rgba(255, 255, 255, 0.15);
      color: white;
      border: 1px solid #fff;
    }

    /* Featured Movies */
    .featured {
      padding: 80px 60px;
      text-align: center;
    }

    .featured h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.6rem;
      margin-bottom: 50px;
    }

    .movies-container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 45px;
    }

    .movie {
      width: 200px;
      text-align: center;
    }

    .movie img {
      width: 100%;
      border-radius: 20px;
      transition: transform 0.3s ease;
    }

    .movie img:hover {
      transform: scale(1.05);
    }

    .movie h3 {
      margin-top: 10px;
      font-family: 'Playfair Display', serif;
    }

    .movie p {
      font-size: 0.9rem;
      color: #666;
    }

    footer {
      background: #000;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }

    /* Trailers Section  */
    .latest-trailers {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 18px 25px;
      background: #f7f8fa;
    }

    .trailers-container {
      display: flex;
      gap: 40px;
      width: 100%;
      max-width: 1300px;
    }

    /* LEFT PANEL */
    .trailers-left {
      flex: 1.1;
      background: #fff;
      border-radius: 20px;
      padding: 18px 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
    }

    .trailers-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .trailers-header h2 {
      font-size: 1.8rem;
      color: #0b0b2b;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .trailers-header h2 span {
      color: #ff4d4d;
    }

    /* Scrollable Trailer Row */
    .trailer-cards {
      display: flex;
      overflow-x: auto;
      gap: 18px;
      margin-bottom: 25px;
      scroll-behavior: smooth;
      padding-bottom: 8px;
      scrollbar-width: thin;
      scrollbar-color: #ff4d4d #f0f0f0;
    }

    /*  Scrollbar  */
    .trailer-cards::-webkit-scrollbar {
      height: 8px;
    }

    .trailer-cards::-webkit-scrollbar-thumb {
      background: #ff4d4d;
      border-radius: 10px;
    }

    .trailer-cards::-webkit-scrollbar-track {
      background: #f0f0f0;
    }

    /* Trailer Cards */
    .trailer-card {
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      cursor: pointer;
      flex: 0 0 42%;
      height: 190px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 2px solid transparent;
    }

    .trailer-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 12px;
    }

    .trailer-card.active {
      border-color: #ff4d4d;
      transform: scale(1.05);
    }

    .trailer-card:hover {
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .trailer-info {
      position: absolute;
      bottom: 12px;
      left: 12px;
      color: #fff;
      font-family: 'Playfair Display', serif;
      font-size: 1rem;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8);
    }

    .trailer-info h3 {
      font-size: 1.05rem;
      font-weight: 600;
      margin-bottom: 3px;
    }

    /* Now Trending Section */
    .now-trending {
      margin-top: 15px;
      font-size: 1.4rem;
      color: #0b0b2b;
      font-family: 'Playfair Display', serif;
    }

    .trending-list {
      margin-top: 15px;
    }

    .trend-item {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 12px;
      cursor: pointer;
      padding: 8px;
      border-radius: 10px;
      transition: background 0.3s ease;
    }

    .trend-item:hover {
      background: #fef2f2;
    }

    .trend-item img {
      width: 55px;
      height: 55px;
      border-radius: 10px;
      object-fit: cover;
    }

    .trend-item h4 {
      font-family: 'Playfair Display', serif;
      font-size: 1rem;
    }

    .trend-item p {
      font-size: 0.85rem;
      color: #555;
    }

    /* RIGHT PANEL */
    .trailers-right {
      flex: 2;
      background: #fff;
      border-radius: 20px;
      padding: 18px 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .main-trailer {
      position: relative;
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
    }

    .main-trailer img {
      width: 100%;
      border-radius: 20px;
      object-fit: cover;
      height: 400px;
    }

    .play-button {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: #ff1f1f;
      color: #fff;
      font-size: 1.8rem;
      padding: 16px 22px;
      border-radius: 50%;
      cursor: pointer;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .trailer-details {
      margin-top: 22px;
    }

    .trailer-details h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
      margin-bottom: 8px;
    }

    .genre-tags span {
      background: #ffe1e1;
      color: #ff4d4d;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 0.85rem;
      margin-right: 6px;
    }

    .trailer-details p {
      margin-top: 8px;
      font-size: 0.95rem;
      color: #444;
    }

    .credits {
      margin-top: 20px;
    }

    .credits-list {
      display: flex;
      gap: 12px;
      margin-top: 8px;
    }

    .credits-list img {
      width: 45px;
      height: 45px;
      border-radius: 50%;
    }

    /*footer*/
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

    .footer-section h2 span {
      color: #fff;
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
    <div class="logo"><i class="fas fa-film"></i> Muzzi Ticket</div>
    <ul class="nav-links">
      <li class="active">
        <a href="front.php">Home</a>
        <span class="dot"></span>
      </li>
      <li><a href="movie.php">Movies</a></li>
      <li><a href="bookings.php">Bookings</a></li>
      <li><a href="about.php">About Us</a></li>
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

  <!-- Hero Section with Background Video -->
  <section class="hero">
    <video autoplay muted loop>
      <source src="https://www.pexels.com/download/video/5978392/" type="video/mp4">
    </video>
    <div class="hero-content">
      <h1>Rise Beyond</h1>
      <p>An epic journey beyond the skies. Soar through boundless horizons, uncover celestial wonders, and experience the magic of a world where dreams rise higher than the stars.</p>
      <div class="rating">
        <span>⭐</span><span>⭐</span><span>⭐</span><span>⭐</span><span>⭐</span> 7.8/10 • Adventure • Fantasy • Drama
      </div>
      <div class="hero-buttons">
  <button class="btn book-btn" onclick="window.location.href='movie.php'">🎟️ Book Movies</button>
  <button class="btn info-btn" onclick="window.location.href='movie.php'">ℹ️ More Info</button>
</div>

    </div>
  </section>

  <!-- Featured Movies -->
  <section class="featured">
    <h2>Featured Movies</h2>
    <div class="movies-container">
      <div class="movie">
        <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcR4zmTTtl3mhJeKMKNckSFkjapJ9xe-sRoztmQrejDO1H0xx75o" alt="Midnight">
        <h3>Midnight</h3>
        <p>Thriller</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcToy00iXbCIwfY94PA_70vmLAXXifuPHM3FmjDX1cWvUedBtEXxUkvyS0F7hvsq4zrFOEbjpg&s=10" alt="Param Sundari">
        <h3>Param Sundari</h3>
        <p>Comedy</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTmIqeHc8XGosp9ZfYUI_SC6QgwOG6bKTw1BPJ25EMYLYzMtOyz" alt="The Chase">
        <h3>The Chase</h3>
        <p>Thriller</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTsAytimpnYBMXgNDHB6weFVg8BgU3rIxWPFLFHU9Hv4680T2bj" alt="Drawing Closer">
        <h3>Drawing Closer</h3>
        <p>Romance</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcRANTsBQXjcRdNbg5jkIJeLS4sUUNFtQJKkBlTFJ59b5LNTXxHY" alt="Kantara: A Legend Chapter-1">
        <h3>Kantara: A Legend Chapter-1</h3>
        <p>Action/Thriller</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcSFO8tnQ7yzKhq90rVDt068cO0Sf1u-qdllNP_c6m0O1kOsa8Ed" alt="Baaghi 4">
        <h3>Baaghi 4k</h3>
        <p>Action</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcRt0SRSAFqKFjCDXm4h2R3ZXQvUksdd9UcdQhngg8aprttPmbUi" alt="Brave Citizen">
        <h3>Brave Citizen</h3>
        <p>Drama</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcQKQcCm6E6YYQy8Xydz-xyPF7EBxOhfHPzambpxjbOrJgto9Ftd" alt="Raid 2">
        <h3>Raid 2</h3>
        <p>Drama</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvc4yySEpo5i59cUIQm3_RDLho-SeFUvY3lNjJbSCZF2eAQBLg" alt="Kill">
        <h3>Kill</h3>
        <p>Action</p>
      </div>
      <div class="movie">
        <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcSlKHMOinr0oQRqJvmbPWLtr3ekuIvgJ8XEw2Cc6bJMSyG6rWTE" alt="Vedaa">
        <h3>Vedaa</h3>
        <p>Action</p>
      </div>
    </div>
  </section>

  <section class="latest-trailers">
  <div class="trailers-container">

    <!-- LEFT PANEL (unchanged) -->
    <div class="trailers-left">
      <div class="trailers-header">
        <h2><i class="fa-solid fa-clapperboard"></i> Latest <span>Trailers</span></h2>
        <p>10 trailers</p>
      </div>

      <div class="trailer-cards">
        <div class="trailer-card active" onclick="selectTrailer(0)">
          <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcTmBz_s0vLRmUzoEtm8w_bScL-uiliSBgFAavBnQCk0sVeeKCCN" alt="Man in Love">
          <div class="trailer-info"><h3>Man in Love</h3><p>Drama, Romance</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(1)">
          <img src="https://upload.wikimedia.org/wikipedia/en/3/33/Love_My_Scent_film_poster.jpg" alt="Love My Scent">
          <div class="trailer-info"><h3>Love My Scent</h3><p>Romance, Comedy</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(2)">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIbw7TK-yC2DZVcj2I7JJHoTYlAjuvKcEk5i6QDq6ajbowa7E5" alt="Tehran">
          <div class="trailer-info"><h3>Tehran</h3><p>Action, Thriller</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(3)">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkNeYGwWeQEwOoPhxW93QIeNUWnLmEvMPwTw9AlDBGN4uXjIAcOEwz2z2yZL8BpXHp3ZYyjQ&s=10" alt="Joker">
          <div class="trailer-info"><h3>Joker</h3><p>Crime, Drama</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(4)">
          <img src="https://cdn.marvel.com/content/2x/005smp_com_mas_mob_03_3.jpg" alt="Spider-Man: No Way Home">
          <div class="trailer-info"><h3>Spider-Man: No Way Home</h3><p>Action, Adventure</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(5)">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9DLF2s5RN-fpDb1Rvieh6xp9kHu0Maya-ioMEDMrmZbt737HXhnm9G3ibJ-uxsNpEOeNg&s=10" alt="Frozen II">
          <div class="trailer-info"><h3>Frozen II</h3><p>Animation, Fantasy</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(6)">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ8FFJNBaIXvhEwqXXw40rYYDci8jPlYxWfy9082flliYoZ-SqqZjy0az-G5rIWuSJp2pn7xQ&s=10" alt="Oppenheimer">
          <div class="trailer-info"><h3>Oppenheimer</h3><p>Drama, Biography</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(7)">
          <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcTY4Eyui9jNTpW7HSDEYhHSKRe_JtxiU-NJG5cCfQhvdf5LlCma" alt="Barbie">
          <div class="trailer-info"><h3>Barbie</h3><p>Comedy, Fantasy</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(8)">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSlYz674WFWJZT1uPziFxijT7SvQ9Ir4TnIUNB524gyCCagwWlkkCX6pJdpI-LJzDaoCqiu&s=10" alt="Black Panther 2">
          <div class="trailer-info"><h3>Wakanda Forever</h3><p>Action, Drama</p></div>
        </div>

        <div class="trailer-card" onclick="selectTrailer(9)">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQanLn4C93_fZCHLoMmGhQHJLjM4eHbhN23Eu8OpF7-8wDqBw2ehb_TvjAknVD-8NvtqAinXw&s=10" alt="Fast X">
          <div class="trailer-info"><h3>Fast X</h3><p>Action, Thriller</p></div>
        </div>

      </div> <h3 class="now-trending">Now Trending</h3>
 <div class="trending-list"> 
  <div class="trend-item" onclick="selectTrailer(0)"> 
    <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcTmBz_s0vLRmUzoEtm8w_bScL-uiliSBgFAavBnQCk0sVeeKCCN">
 <div> <h4>Man in Love</h4> 
 <p>Drama, Romance</p> </div> 
</div>

<div class="trend-item" onclick="selectTrailer(1)"> 
  <img src="https://upload.wikimedia.org/wikipedia/en/3/33/Love_My_Scent_film_poster.jpg"> 
  <div> <h4>Love My Scent</h4> 
  <p> Romance, Comedy</p> </div> </div>

   <div class="trend-item" onclick="selectTrailer(2)"> 
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIbw7TK-yC2DZVcj2I7JJHoTYlAjuvKcEk5i6QDq6ajbowa7E5"> 
    <div> <h4>Tehran</h4>
     <p> Action, Thriller</p> </div> </div>
     
     <div class="trend-item" onclick="selectTrailer(3)">
       <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkNeYGwWeQEwOoPhxW93QIeNUWnLmEvMPwTw9AlDBGN4uXjIAcOEwz2z2yZL8BpXHp3ZYyjQ&s=10">
        <div>
         <h4>Joker</h4>
          <p>Crime, Drama, Thriller</p> </div> </div> 
          
          <div class="trend-item" onclick="selectTrailer(4)"> 
            <img src="https://cdn.marvel.com/content/2x/005smp_com_mas_mob_03_3.jpg"> 
            <div> <h4>Spider-Man: No Way Home</h4> 
            <p>Action, Adventure, Sci-Fi</p> </div> </div> </div> </div>


    <!-- RIGHT PANEL  -->
    <div class="trailers-right">
      <div class="main-trailer" style="position:relative;">
        <img id="mainPoster" src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcTmBz_s0vLRmUzoEtm8w_bScL-uiliSBgFAavBnQCk0sVeeKCCN" 
        alt="Trailer Poster" style="width:100%;border-radius:20px;object-fit:cover;height:400px;">
        <iframe id="mainVideo" width="100%" height="400" style="display:none;border:none;border-radius:20px;" allowfullscreen></iframe>
        <div class="play-button" id="playBtn"><i class="fa-solid fa-play"></i></div>
        <button id="closeVideoBtn" style="display:none;position:absolute;top:15px;right:20px;background:#ff1f1f;color:#fff;border:none;padding:8px 14px;border-radius:8px;cursor:pointer;font-weight:600;">✖ Close</button>
      </div>

      <div class="trailer-details">
        <h3 id="trailerTitle">Man in Love</h3>
        <div class="genre-tags" id="trailerGenres"><span>Drama</span><span>Romance</span></div>
        <p id="trailerDesc">Watch the latest trailer now.</p>
      </div>
    </div>

  </div>
</section>

  <!-- ===== FOOTER SECTION ===== -->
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

 <script>
const trailers = [
  {title:"Man in Love",
    img:"https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcTmBz_s0vLRmUzoEtm8w_bScL-uiliSBgFAavBnQCk0sVeeKCCN",
    vid:"https://www.youtube.com/watch?v=udr78TOy-Kg",
    genres:["Drama","Romance"],
    desc:"A debt collector strikes a deal with a debt-ridden woman struggling to care for her ailing father: he will take care of her bills if she agrees to date him."
  },
  {title:"Love My Scent",
    img:"https://upload.wikimedia.org/wikipedia/en/3/33/Love_My_Scent_film_poster.jpg",
    vid:"https://www.vidio.com/watch/8572334-love-my-scent-trailer",
    genres:["Romance","Comedy"],
    desc:"Changsu get a special perfume. The perfume has a special thing that appeals to women. Ara is attracted to the perfume and meets Changsu."
  },
  {title:"Tehran",
    img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQG5a2fdrP6r0gdgVb8a3M5r5WZcYzQe51x4UT2vLjuMWOkQacHAFU4kMfY6Lx2wHiFTqt4-g&s=10",
    vid:"https://www.youtube.com/watch?v=WdMreqaM2J4",
    genres:["Action","Sci-Fi"],
    desc:"An officer tries to expose the truth about an explosive detonation within Delhi in 2012. However, his country abandons him during his quest, and he falls in the crosshairs of Iran.."
  },
  {title:"Joker",
    img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkNeYGwWeQEwOoPhxW93QIeNUWnLmEvMPwTw9AlDBGN4uXjIAcOEwz2z2yZL8BpXHp3ZYyjQ&s=10",
    vid:"https://www.imdb.com/video/vi2883960089/?ref_=ext_shr_lnk",
    genres:["Crime","Drama"],
    desc:"Arthur Fleck, a party clown, leads an impoverished life with his ailing mother. However, when society shuns him and brands him as a freak, he decides to embrace the life of crime and chaos."
  },
  {title:"Spider-Man: No Way Home",
    img:"https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcQtU4DiRFRr0155DjcHlSsgJy9opzt_MPMJmHfG4MEa31-A82Xb",
    vid:"https://www.netflix.com/in/title/81465707",
    genres:["Action","Adventure"],
    desc:"Spider-Man seeks the help of Doctor Strange to forget his exposed secret identity as Peter Parker. However, Strange's spell goes horribly wrong, leading to unwanted guests entering their universe."
  },
  {title:"Frozen II",
    img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9DLF2s5RN-fpDb1Rvieh6xp9kHu0Maya-ioMEDMrmZbt737HXhnm9G3ibJ-uxsNpEOeNg&s=10",
    vid:"https://www.imdb.com/video/vi2738076697/",
    genres:["Animation","Fantasy"],
    desc:"Three years after her coronation when Elsa celebrates Autumn, she hears a mysterious voice. She follows that voice along with Anna and their friends as they are forced to uncover the truth."
  },
  {title:"Oppenheimer",
    img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ8FFJNBaIXvhEwqXXw40rYYDci8jPlYxWfy9082flliYoZ-SqqZjy0az-G5rIWuSJp2pn7xQ&s=10",
    vid:"https://www.youtube.com/watch?v=bK6ldnjE3Y0",
    genres:["Drama","Biography"],
    desc:"During World War II, Lt. Gen. Leslie Groves Jr. appoints physicist J. Robert Oppenheimer to work on the top-secret Manhattan Project. Oppenheimer and a team of scientists spend years developing and designing the atomic bomb. Their work comes to fruition on July 16, 1945, as they witness the world's first nuclear explosion, forever changing the course of history."
  },
  {title:"Barbie",
    img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROuK_Bl8jrLUP7fo3hsDC4XC2AC1WR1CAXS3G1SVqDPZE0pgFTQKnr8P2_cKmRuXg03nPE&s=10",
    vid:"https://www.netflix.com/in/title/80157969",
    genres:["Comedy","Fantasy"],
    desc:"Barbie steps into the real world."
  },
  {title:"Wakanda Forever",
    img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSlYz674WFWJZT1uPziFxijT7SvQ9Ir4TnIUNB524gyCCagwWlkkCX6pJdpI-LJzDaoCqiu&s=10",
    vid:"https://www.hotstar.com/in/movies/black-panther-wakanda-forever/1260118821",
    genres:["Action","Drama"],
    desc:"Wakanda faces a new challenge."
  },
  {title:"Fast X",
    img:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQanLn4C93_fZCHLoMmGhQHJLjM4eHbhN23Eu8OpF7-8wDqBw2ehb_TvjAknVD-8NvtqAinXw&s=10",
    vid:"https://www.youtube.com/watch?v=32RAq6JzY-w",
    genres:["Action","Thriller"],
    desc:"Family meets revenge."
  }
];

function selectTrailer(index){
  const poster=document.getElementById("mainPoster");
  const video=document.getElementById("mainVideo");
  const playBtn=document.getElementById("playBtn");
  const closeBtn=document.getElementById("closeVideoBtn");
  const t=trailers[index];

  document.querySelectorAll(".trailer-card").forEach(c=>c.classList.remove("active"));
  document.querySelectorAll(".trailer-card")[index].classList.add("active");

  poster.src=t.img;
  document.getElementById("trailerTitle").textContent=t.title;
  document.getElementById("trailerDesc").textContent=t.desc;
  const g=document.getElementById("trailerGenres");
  g.innerHTML="";
  t.genres.forEach(x=>{const s=document.createElement("span");s.textContent=x;g.appendChild(s);});

  poster.style.display="block";
  playBtn.style.display="block";
  video.style.display="none";
  closeBtn.style.display="none";
  video.src="";

  playBtn.onclick=()=>{
    const embedUrl=t.vid.replace("watch?v=","embed/").split("&")[0];
    poster.style.display="none";
    playBtn.style.display="none";
    video.style.display="block";
    closeBtn.style.display="block";
    video.src=embedUrl+"?autoplay=1";
  };

  closeBtn.onclick=()=>{
    video.src="";
    video.style.display="none";
    closeBtn.style.display="none";
    poster.style.display="block";
    playBtn.style.display="block";
  };
}

selectTrailer(0);
</script>


  </script>


</body>

</html>
