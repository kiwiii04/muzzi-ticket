<?php
include "backend/db.php";
session_start();

if (!isset($_GET['id'])) {
    die("Movie not found!");
}

$id = intval($_GET['id']);
$query = "SELECT * FROM movies WHERE id = $id";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    die("Movie not found!");
}

$movie = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($movie['title']); ?> | CineVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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
            min-height: 100vh;
            padding: 40px 80px;
        }

        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #ff3c3c;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #e03030;
        }

        .movie-container {
            display: flex;
            align-items: flex-start;
            gap: 50px;
            margin-top: 80px;
        }

        .poster img {
            width: 300px;
            height: 450px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 6px 25px rgba(255, 60, 60, 0.4);
        }

        .details {
            flex: 1;
        }

        .details h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: #ff4d4d;
        }

        .meta {
            margin: 10px 0 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #ccc;
            font-size: 1rem;
        }

        .meta i {
            color: #ff4d4d;
        }

        .badge {
            background: #ff4d4d;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            color: #fff;
        }

        .description {
            color: #bbb;
            margin-top: 15px;
            line-height: 1.7;
        }

        .showtimes {
            margin-top: 40px;
            background: #141a2a;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        }

        .showtimes h2 {
            color: #ff4d4d;
            font-family: 'Playfair Display', serif;
            margin-bottom: 25px;
            font-size: 1.6rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .date-buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .date {
            background: #1d2233;
            padding: 14px 30px;
            border-radius: 12px;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            text-align: center;
            border: 2px solid transparent;
            min-width: 120px;
        }

        .date:hover {
            background: #ff4d4d;
        }

        .date.selected {
            background: #ff4d4d;
            color: #fff;
        }

        .time-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .time {
            background: #1d2233;
            padding: 12px 25px;
            border-radius: 30px;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .time:hover {
            background: #ff4d4d;
        }

        .time.selected {
            background: #ff4d4d;
            color: #fff;
        }

        .buttons {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .poster {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .trailer-container {
            margin-top: 25px;
        }

        .watch-trailer-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e50914;
            color: #fff;
            text-decoration: none;
            padding: 14px 50px;
            border-radius: 40px;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .watch-trailer-btn i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .watch-trailer-btn:hover {
            background: #c40811;
            transform: translateY(-2px);
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.4);
        }

        .book-btn {
            background: #ff3c3c;
            color: #fff;
            border: none;
            padding: 14px 35px;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .book-btn:hover {
            background: #e03030;
        }

        @media (max-width: 768px) {
            .movie-container {
                flex-direction: column;
                align-items: center;
            }
            .poster img {
                width: 250px;
                height: 380px;
            }
            .details {
                text-align: center;
            }
            .buttons {
                align-items: center;
            }
        }
    </style>
</head>

<body>
    <button class="back-btn" onclick="window.history.back();"><i class="fa-solid fa-arrow-left"></i></button>

    <div class="movie-container">
        <div class="poster">
            <img src="<?= htmlspecialchars($movie['poster']); ?>" alt="<?= htmlspecialchars($movie['title']); ?>">

            <!-- Watch Trailer Button -->
            <?php if (!empty($movie['trailer_link'])): ?>
                <div class="trailer-container">
                    <a href="<?= htmlspecialchars($movie['trailer_link']); ?>" target="_blank" class="watch-trailer-btn">
                        <i class="fa-solid fa-play"></i> Watch Trailer
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="details">
            <h1><?= htmlspecialchars($movie['title']); ?></h1>
            <div class="meta">
                <span><i class="fa-solid fa-star"></i> <?= htmlspecialchars($movie['rating']); ?></span>
                <span><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($movie['duration']); ?></span>
                <span class="badge"><?= htmlspecialchars($movie['genre']); ?></span>
            </div>

            <p class="description"><?= nl2br(htmlspecialchars($movie['description'])); ?></p>

            <!-- Showtimes Section -->
            <div class="showtimes">
                <h2><i class="fa-regular fa-calendar-days"></i> Showtimes</h2>

                <!-- Dates -->
                <div class="date-buttons">
                    <?php
                    $dates = explode(',', $movie['dates']);
                    foreach ($dates as $date) {
                        echo '<div class="date">' . htmlspecialchars(trim($date)) . '</div>';
                    }
                    ?>
                </div>

                <!-- Times -->
                <div class="time-buttons">
                    <?php
                    $times = explode(',', $movie['showtimes']);
                    foreach ($times as $time) {
                        echo '<div class="time">' . htmlspecialchars(trim($time)) . '</div>';
                    }
                    ?>
                </div>

            <!-- Book Button -->
            <div class="buttons">
                <button class="book-btn" id="bookBtn"><i class="fa-solid fa-ticket"></i> Book Tickets</button>
            </div>
        </div>
    </div>

    <script>
        let selectedDate = "";
        let selectedTime = "";

        document.querySelectorAll(".date").forEach(date => {
            date.addEventListener("click", () => {
                document.querySelectorAll(".date").forEach(d => d.classList.remove("selected"));
                date.classList.add("selected");
                selectedDate = date.textContent.trim();
            });
        });

        document.querySelectorAll(".time").forEach(time => {
            time.addEventListener("click", () => {
                document.querySelectorAll(".time").forEach(t => t.classList.remove("selected"));
                time.classList.add("selected");
                selectedTime = time.textContent.trim();
            });
        });

        document.getElementById("bookBtn").addEventListener("click", () => {
            if (selectedDate && selectedTime) {
                const movieId = <?= $movie['id']; ?>;
                window.location.href = `seatbooking.php?id=${movieId}&date=${encodeURIComponent(selectedDate)}&time=${encodeURIComponent(selectedTime)}`;
            } else {
                alert("Please select both a date and a showtime before booking!");
            }
        });
    </script>
</body>
</html>
