<?php
include "backend/db.php";
session_start();

$movie_id = $_GET['id'] ?? null;
$date = $_GET['date'] ?? "Wed, 24 Sept, 2025";
$time = $_GET['time'] ?? "04:00 PM";

$query = "SELECT * FROM movies WHERE id = $movie_id";
$result = $conn->query($query);

if (!$result || $result->num_rows === 0) {
    die("Movie not found!");
}

$movie = $result->fetch_assoc();

// ✅ Get dynamic prices set by admin
$standard_price = $movie['standard_price'] ?? 250;
$recliner_price = $movie['recliner_price'] ?? 375;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($movie['title']); ?> | Muzii Tickets</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* 🌑 GENERAL */
body {
    background-color: #0a0a16;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    text-align: center;
    padding: 10px 10px;
}

h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 3px;
}

.date-time {
    color: #ccc;
    font-size: 1rem;
    margin-bottom: 15px;
}

/* 🖥️ SCREEN */
.screen {
    width: 80%;
    height: 120px;
    margin: 0 auto 40px;
    background: linear-gradient(to top, #141727, #1b1f33);
    border-radius: 0 0 200px 200px;
    box-shadow: 0 5px 25px rgba(255, 60, 60, 0.3);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}
.screen h3 {
    color: #ccc;
    margin-bottom: 5px;
}
.screen small {
    color: #777;
}

/* 💺 SEATING GRID */
.container {
    max-width: 1000px;
    margin: auto;
}
.row {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 12px 0;
    gap: 10px;
}
.row-label {
    color: #ff3c3c;
    font-weight: 600;
    margin-right: 15px;
}
.seat {
    width: 45px;
    height: 45px;
    background: #1b1f33;
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 0.9rem;
    transition: 0.3s ease;
}
.seat:hover {
    background: #ff3c3c;
}
.seat.selected {
    background: #ff3c3c;
    box-shadow: 0 0 10px rgba(255, 60, 60, 0.5);
}
.seat.recliner {
    background: #113322;
}
.seat.recliner.selected {
    background: #00b85c;
}
.row-type {
    color: #aaa;
    margin-left: 10px;
    font-size: 0.9rem;
}

/* 🧾 BOOKING SUMMARY */
.booking-summary {
    margin: 50px auto;
    background: #141727;
    border-radius: 15px;
    padding: 30px;
    width: 85%;
    max-width: 900px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 30px;
    box-shadow: 0 0 20px rgba(255,60,60,0.1);
}

/* Left section */
.summary {
    flex: 1;
    text-align: left;
}
.summary h2 {
    color: #ff3c3c;
    margin-bottom: 15px;
}
.summary p {
    color: #ccc;
    margin: 5px 0;
}
.summary .seats {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
}
.summary .seat-tag {
    background: #ff3c3c;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.9rem;
}

/* Pricing Info Box */
.pricing {
    flex: 0.5;
    background: #1b1f33;
    border-radius: 10px;
    padding: 20px;
    text-align: left;
}
.pricing h3 {
    color: #ff3c3c;
    margin-bottom: 15px;
}
.price-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}
.price-row span:first-child {
    color: #ccc;
}
.price-row span:last-child {
    font-weight: 600;
}
.price-row .standard { color: #ff3c3c; }
.price-row .recliner { color: #00b85c; }

/* 💰 Total */
.total {
    margin-top: 10px;
    font-weight: 600;
    color: #fff;
    font-size: 1.2rem;
}

/* 🎟️ BUTTONS */
.buttons {
    margin-top: 25px;
    display: flex;
    gap: 20px;
}
button {
    border: none;
    padding: 14px 35px;
    border-radius: 30px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}
.clear-btn {
    background: #1b1f33;
    color: #fff;
}
.clear-btn:hover {
    background: #333;
}
.confirm-btn {
    background: #ff3c3c;
    color: #fff;
    box-shadow: 0 0 20px rgba(255, 60, 60, 0.3);
}
.confirm-btn:hover {
    background: #e03030;
}
</style>
</head>

<body>

<h1><?= htmlspecialchars($movie['title']); ?></h1>
<p class="date-time"><?= htmlspecialchars($date); ?>, <?= htmlspecialchars($time); ?></p>

<div class="screen">
    <h3>CURVED SCREEN</h3>
    <small>Please face the screen — enjoy the show</small>
</div>

<div class="container">
    <?php
    $rows = ['A', 'B', 'C', 'D', 'E'];
    foreach ($rows as $r) {
        echo "<div class='row'>";
        echo "<span class='row-label'>$r</span>";
        for ($i = 1; $i <= 8; $i++) {
            $seatType = ($r == 'D' || $r == 'E') ? 'recliner' : 'standard';
            echo "<div class='seat $seatType' data-seat='{$r}{$i}' data-type='$seatType'>$i</div>";
        }
        echo "<span class='row-type'>".($r == 'D' || $r == 'E' ? 'Recliner' : 'Standard')."</span>";
        echo "</div>";
    }
    ?>
</div>

<!-- Booking Summary -->
<div class="booking-summary">
    <div class="summary">
        <h2><i class="fa-solid fa-ticket"></i> Booking Summary</h2>
        <p><strong>Selected Seats:</strong> <span id="seatCount">0</span></p>
        <div class="seats" id="selectedSeats"></div>
        <p class="total">Total Amount: <span id="totalAmount">₹0</span></p>

        <div class="buttons">
            <button class="clear-btn" id="clearBtn">Clear</button>
            <button class="confirm-btn" id="confirmBtn">Confirm Booking</button>
        </div>
    </div>

    <div class="pricing">
        <h3><i class="fa-solid fa-wallet"></i> Pricing Info</h3>
        <div class="price-row">
    <span>Standard</span>
    <span class="standard">₹<?= $standard_price; ?></span>
</div>
<div class="price-row">
    <span>Recliner</span>
    <span class="recliner">₹<?= $recliner_price; ?></span>
</div>

</div>
<script>
const seats = document.querySelectorAll('.seat');
const seatCount = document.getElementById('seatCount');
const selectedSeatsContainer = document.getElementById('selectedSeats');
const totalAmount = document.getElementById('totalAmount');
const clearBtn = document.getElementById('clearBtn');
const confirmBtn = document.getElementById('confirmBtn');

const standardPrice = <?= $standard_price; ?>;
const reclinerPrice = <?= $recliner_price; ?>;
const movieId = <?= $movie_id; ?>;
const showDate = "<?= $date; ?>";
const showTime = "<?= $time; ?>";

let selectedSeats = [];

seats.forEach(seat => {
    seat.addEventListener('click', () => {
        seat.classList.toggle('selected');
        const seatId = seat.dataset.seat;

        if (selectedSeats.includes(seatId)) {
            selectedSeats = selectedSeats.filter(s => s !== seatId);
        } else {
            selectedSeats.push(seatId);
        }

        updateSummary();
    });
});

clearBtn.addEventListener('click', () => {
    seats.forEach(s => s.classList.remove('selected'));
    selectedSeats = [];
    updateSummary();
});

confirmBtn.addEventListener('click', () => {
    if (selectedSeats.length === 0) {
        alert("Please select at least one seat!");
        return;
    }

    const total = parseFloat(totalAmount.textContent.replace("₹", "").trim());

    // 🔥 Save booking via AJAX
    fetch("backend/save-booking.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
            movie_id: movieId,
            seats: selectedSeats.join(", "),
            total: total,
            show_date: showDate,
            show_time: showTime
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            alert("🎟 Booking Confirmed Successfully!");
            window.location.href = "bookings.php"; // Redirect user to their bookings page
        } else {
            alert("⚠️ " + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Something went wrong. Please try again.");
    });
});

function updateSummary() {
    seatCount.textContent = selectedSeats.length;
    selectedSeatsContainer.innerHTML = selectedSeats.map(seat => `<span class='seat-tag'>${seat}</span>`).join('');

    let total = 0;
    selectedSeats.forEach(seatId => {
        const seatEl = document.querySelector(`[data-seat="${seatId}"]`);
        const type = seatEl.dataset.type;
        total += type === 'recliner' ? reclinerPrice : standardPrice;
    });

    totalAmount.textContent = '₹' + total;
}
</script>


</body>
</html>
