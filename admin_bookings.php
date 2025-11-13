<?php
session_start();
include "../backend/db.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.html");
    exit();
}

// Fetch all bookings with user and movie info
$query = "
    SELECT b.id AS booking_id, b.user_id, b.movie_id, b.seats, b.show_date, b.show_time, 
           b.total_amount, b.booking_date, 
           m.title AS movie_title, 
           u.username AS user_name, u.email AS user_email
    FROM bookings b
    JOIN movies m ON b.movie_id = m.id
    JOIN users u ON b.user_id = u.id
    ORDER BY b.booking_date DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Bookings | Muzii Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    background: #0a0a16;
    color: #fff;
    font-family: "Poppins", sans-serif;
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    background: #141727;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    padding: 25px 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.5);
}
.logo {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 10px;
    margin-bottom: 50px;
}
.logo i { font-size: 38px; color: #ff3c3c; }
.logo h1 { font-size: 26px; color: #ff3c3c; font-weight: 700; }

.nav-links { display: flex; flex-direction: column; gap: 10px; }
.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    border-radius: 12px;
    color: #c4c4c4;
    text-decoration: none;
    transition: 0.3s;
}
.nav-item:hover, .nav-item.active {
    background: #ff3c3c;
    color: #fff;
}

.logout-btn {
    background: #ff3c3c;
    color: #fff;
    text-decoration: none;
    text-align: center;
    padding: 14px 0;
    border-radius: 12px;
}

/* MAIN CONTENT */
.main {
    flex: 1;
    margin-left: 280px;
    padding: 40px;
}
h1 {
    text-align: center;
    color: #ff3c3c;
    margin-bottom: 40px;
}

.search-bar {
    display: flex;
    justify-content: center;
    margin-bottom: 25px;
}
.search-bar input {
    width: 400px;
    padding: 12px 18px;
    border: none;
    border-radius: 8px;
    background: #1b1f33;
    color: #fff;
    font-size: 15px;
}
.search-bar input::placeholder { color: #888; }

/* TABLE */
.table-container {
    background: #141727;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(255, 60, 60, 0.15);
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 14px 18px;
    text-align: left;
    border-bottom: 1px solid #1f2233;
}
th {
    background: #1b1f33;
    color: #ff3c3c;
    text-transform: uppercase;
    font-size: 14px;
}
td {
    color: #ddd;
    font-size: 15px;
    vertical-align: middle;
}
tr:hover {
    background: rgba(255, 255, 255, 0.05);
}
.cancel-btn {
    background: transparent;
    border: 1px solid #ff3c3c;
    color: #ff3c3c;
    padding: 6px 14px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: 0.3s;
}
.cancel-btn:hover {
    background: #ff3c3c;
    color: #fff;
}

.empty {
    text-align: center;
    color: #999;
    font-size: 18px;
    padding: 40px;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .main { padding: 20px; margin-left: 250px; }
    table { font-size: 13px; }
}
</style>
</head>

<body>
<!-- Sidebar -->
<div class="sidebar">
    <div>
        <div class="logo">
            <i class="fa-solid fa-clapperboard"></i>
            <h1>Muzii Admin</h1>
        </div>
        <div class="nav-links">
            <a href="admin.php" class="nav-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="add-movie.php" class="nav-item"><i class="fa-solid fa-film"></i> Add Movie</a>
            <a href="manage-movies.php" class="nav-item"><i class="fa-solid fa-list"></i> Manage Movies</a>
            <a href="users.php" class="nav-item"><i class="fa-solid fa-user"></i> Users</a>
            <a href="admin_bookings.php" class="nav-item active"><i class="fa-solid fa-ticket"></i> Bookings</a>
        </div>
    </div>
    <a href="../backend/logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<!-- Main -->
<div class="main">
    <h1>Manage Bookings</h1>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search by movie, user, or date...">
    </div>

    <div class="table-container">
        <?php if ($result->num_rows > 0): ?>
        <table id="bookingsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Movie</th>
                    <th>Seats</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Amount</th>
                    <th>Booked On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= htmlspecialchars($row['booking_id']); ?></td>
                    <td><?= htmlspecialchars($row['user_name']); ?><br><small style="color:#aaa;"><?= htmlspecialchars($row['user_email']); ?></small></td>
                    <td><?= htmlspecialchars($row['movie_title']); ?></td>
                    <td><?= htmlspecialchars($row['seats']); ?></td>
                    <td><?= htmlspecialchars($row['show_date']); ?></td>
                    <td><?= htmlspecialchars($row['show_time']); ?></td>
                    <td>₹<?= htmlspecialchars($row['total_amount']); ?></td>
                    <td><?= htmlspecialchars($row['booking_date']); ?></td>
                    <td><button class="cancel-btn" data-id="<?= htmlspecialchars($row['booking_id']); ?>">Cancel</button></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p class="empty">No bookings found 🎬</p>
        <?php endif; ?>
    </div>
</div>

<script>
// Cancel Booking
document.querySelectorAll(".cancel-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    const bookingId = btn.dataset.id;
    if (confirm("Are you sure you want to cancel this booking?")) {
      fetch("../cancel_booking.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `booking_id=${bookingId}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === "success") {
          alert("Booking cancelled successfully!");
          btn.closest("tr").remove();
        } else {
          alert("Failed to cancel booking.");
        }
      });
    }
  });
});

// Search Functionality
document.getElementById("searchInput").addEventListener("keyup", function() {
  const query = this.value.toLowerCase();
  document.querySelectorAll("#bookingsTable tbody tr").forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(query) ? "" : "none";
  });
});
</script>
</body>
</html>
