<?php
session_start();
include "backend/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: log.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
    SELECT b.*, m.title, m.poster, m.language 
    FROM bookings b 
    JOIN movies m ON b.movie_id = m.id 
    WHERE b.user_id = ? 
    ORDER BY b.id DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🎟 My Bookings | CineVerse</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
    background: radial-gradient(circle at top, #0d0d1a, #080811);
    color:#fff;
    padding:40px 10px;
    overflow-x:hidden;
}

/* ✅ NAVBAR */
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
  text-decoration: none;
  transition: background 0.3s ease;
}
.login-btn:hover {
  background: #e63e3e;
}

/* TITLE */
h1{
    margin-top:120px;
    text-align:center;
    color:#ff3c3c;
    font-size:2.3rem;
    font-weight:700;
    margin-bottom:50px;
    text-shadow:0 0 15px rgba(255,60,60,0.5);
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
}
h1 i{color:#ff3c3c;font-size:1.6rem;}

/* BOOKING CARD */
.container{
    max-width:1050px;
    margin:auto;
    display:flex;
    flex-direction:column;
    gap:30px;
}
.booking-card{
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:linear-gradient(145deg, #121225, #0a0a16);
    border-radius:18px;
    padding:25px 30px;
    box-shadow:0 0 25px rgba(255,60,60,0.12);
    border:1px solid rgba(255,255,255,0.05);
    transition:.3s;
    cursor:pointer;
}
.booking-card:hover{
    transform:translateY(-4px);
    box-shadow:0 0 30px rgba(255,60,60,0.25);
}
.poster{
    width:120px;
    height:170px;
    border-radius:12px;
    object-fit:cover;
    flex-shrink:0;
}
.details{
    flex:1;
    padding-left:30px;
}
.details h2{
    color:#ff3c3c;
    font-size:1.4rem;
    margin-bottom:8px;
}
.details p{
    color:#c4c4c4;
    font-size:0.95rem;
    margin:4px 0;
}
.details strong{color:#fff;}
.details small{
    display:block;
    margin-top:10px;
    font-size:0.85rem;
    color:#777;
}
.price-actions {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 10px;
}
.price-tag{
    background:linear-gradient(90deg,#ff3c3c,#ff6a6a);
    color:#fff;
    font-weight:600;
    font-size:0.95rem;
    padding:8px 16px;
    border-radius:25px;
    box-shadow:0 0 15px rgba(255,60,60,0.4);
}
.cancel-btn {
  background: transparent;
  border: 1px solid #ff4d4d;
  color: #ff4d4d;
  padding: 6px 14px;
  border-radius: 20px;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s ease;
}
.cancel-btn:hover {
  background: #ff4d4d;
  color: #fff;
}
.empty{text-align:center;color:#888;margin-top:80px;font-size:1.2rem;}

/*  Ticket Modal */
.ticket-modal{
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.85);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}
.ticket-content{
    background:#fff;
    color:#111;
    width:360px;
    border-radius:20px;
    padding:25px;
    text-align:center;
    position:relative;
}
.ticket-content img{
    width:100px;
    border-radius:10px;
    margin-bottom:10px;
}
.ticket-content h3{color:#ff3c3c;margin-bottom:5px;}
.ticket-content p{margin:4px 0;color:#333;font-size:0.9rem;}
.ticket-content canvas{margin:10px auto;}
.close-btn{
    position:absolute;
    top:10px;
    right:15px;
    font-size:1.3rem;
    background:none;
    border:none;
    color:#333;
    cursor:pointer;
}
.ticket-footer{
    margin-top:10px;
    border-top:1px solid #ccc;
    padding-top:8px;
    font-size:0.9rem;
}
</style>
</head>
<body>

<nav>
    <div class="logo"><i class="fas fa-film"></i>Muzzi Ticket</div>
    <ul class="nav-links">
      <li><a href="front.php">Home</a></li>
      <li><a href="movie.php">Movies</a></li>
      <li class="active"><a href="bookings.php">Bookings</a><span class="dot"></span></li>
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

<h1><i class="fa-solid fa-ticket"></i>My Bookings</h1>

<div class="container">
<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="booking-card"
             data-title="<?= htmlspecialchars($row['title']); ?>"
             data-poster="<?= htmlspecialchars($row['poster']); ?>"
             data-seats="<?= htmlspecialchars($row['seats']); ?>"
             data-date="<?= htmlspecialchars($row['show_date']); ?>"
             data-time="<?= htmlspecialchars($row['show_time']); ?>"
             data-total="<?= htmlspecialchars($row['total_amount']); ?>"
             data-id="<?= htmlspecialchars($row['id']); ?>">
            <img src="<?= htmlspecialchars($row['poster']); ?>" alt="Poster" class="poster">
            <div class="details">
                <h2><?= htmlspecialchars($row['title']); ?></h2>
                <p><strong>Seats:</strong> <?= htmlspecialchars($row['seats']); ?></p>
                <p><strong>Date:</strong> <?= htmlspecialchars($row['show_date']); ?></p>
                <p><strong>Time:</strong> <?= htmlspecialchars($row['show_time']); ?></p>
                <small>Booked on <?= htmlspecialchars($row['booking_date']); ?></small>
            </div>
            <div class="price-actions">
                <div class="price-tag">₹<?= htmlspecialchars($row['total_amount']); ?></div>
                <button class="cancel-btn" data-id="<?= htmlspecialchars($row['id']); ?>">Cancel</button>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p class="empty">You haven’t booked any tickets yet 🎬<br>Go explore some movies!</p>
<?php endif; ?>
</div>

<!-- Ticket Modal -->
<div class="ticket-modal" id="ticketModal">
  <div class="ticket-content">
    <button class="close-btn" id="closeModal">&times;</button>
    <img id="ticketPoster" src="" alt="Poster">
    <h3 id="ticketTitle"></h3>
    <p><strong>Seats:</strong> <span id="ticketSeats"></span></p>
    <p><strong>Date:</strong> <span id="ticketDate"></span></p>
    <p><strong>Time:</strong> <span id="ticketTime"></span></p>
    <canvas id="ticketQR"></canvas>
    <div class="ticket-footer">
      <p><strong>Total:</strong> ₹<span id="ticketTotal"></span></p>
      <p><strong>Booking ID:</strong> <span id="ticketID"></span></p>
    </div>
  </div>
</div>

<script>
const modal=document.getElementById("ticketModal");
const closeBtn=document.getElementById("closeModal");
const qrCanvas=document.getElementById("ticketQR");
const qr=new QRious({element:qrCanvas,size:150});

// Show ticket modal
document.querySelectorAll(".booking-card").forEach(card=>{
  card.addEventListener("click",()=>{
    document.getElementById("ticketPoster").src=card.dataset.poster;
    document.getElementById("ticketTitle").textContent=card.dataset.title;
    document.getElementById("ticketSeats").textContent=card.dataset.seats;
    document.getElementById("ticketDate").textContent=card.dataset.date;
    document.getElementById("ticketTime").textContent=card.dataset.time;
    document.getElementById("ticketTotal").textContent=card.dataset.total;
    document.getElementById("ticketID").textContent=card.dataset.id;
    qr.value=`Muzzi Ticket | ${card.dataset.title} | ${card.dataset.date} ${card.dataset.time} | Seats: ${card.dataset.seats}`;
    modal.style.display="flex";
  });
});

closeBtn.addEventListener("click",()=>modal.style.display="none");
window.onclick=e=>{if(e.target===modal)modal.style.display="none";}

// Cancel Booking
document.querySelectorAll(".cancel-btn").forEach(btn=>{
  btn.addEventListener("click",e=>{
    e.stopPropagation(); // prevent opening modal
    const bookingId=btn.dataset.id;
    if(confirm("Are you sure you want to cancel this booking?")){
      fetch("cancel_booking.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`booking_id=${bookingId}`
      })
      .then(res=>res.json())
      .then(data=>{
        if(data.status==="success"){
          alert("Booking cancelled successfully!");
          btn.closest(".booking-card").remove();
          if(document.querySelectorAll(".booking-card").length===0){
            document.querySelector(".container").innerHTML="<p class='empty'>You haven’t booked any tickets yet 🎬<br><a href='movie.php' style='color:#ff4d4d;text-decoration:none;font-weight:600;'>Browse Movies →</a></p>";
          }
        }else{
          alert(data.message||"Failed to cancel booking.");
        }
      })
      .catch(err=>{
        console.error("Error:",err);
        alert("Something went wrong!");
      });
    }
  });
});
</script>
</body>
</html>
