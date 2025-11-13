<?php
session_start();
include "../backend/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.html");
    exit();
}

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
    <title>Edit Movie | Muzii Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #0a0a16;
            color: #fff;
            font-family: "Poppins", sans-serif;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: #141727;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            height: 100vh;
            padding: 25px 20px;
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
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-radius: 12px; color: #c4c4c4; text-decoration: none; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #ff3c3c; color: #fff; }

        .logout-btn { background: #ff3c3c; color: #fff; text-decoration: none; text-align: center; padding: 14px 0; border-radius: 12px; }

        .main { flex: 1; padding: 40px; margin-left: 280px; }
        h1 { text-align: center; color: #ff3c3c; margin-bottom: 30px; }

        form {
            background: #141727;
            padding: 50px;
            border-radius: 16px;
            max-width: 850px;
            width: 90%;
            margin: 0 auto;
            box-shadow: 0 0 20px rgba(255, 60, 60, 0.15);
        }

        label { display: block; margin: 15px 0 8px; font-weight: 500; }
        input, textarea, select {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #1b1f33;
            color: #fff;
            font-size: 15px;
        }

        input::placeholder, textarea::placeholder { color: #888; }

        .checkbox-container { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 20px; }
        .checkbox-option {
            background: #1b1f33;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 10px 1px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .checkbox-option input { accent-color: #ff3c3c; width: 18px; height: 18px; cursor: pointer; }

        button {
            background: #ff3c3c;
            color: #fff;
            border: none;
            padding: 14px 25px;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s ease;
        }
        button:hover { background: #e63939; transform: translateY(-2px); }

        img.poster-preview {
            border-radius: 8px;
            margin-top: 8px;
            width: 120px;
            height: auto;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="logo">
            <i class="fa-solid fa-clapperboard"></i>
            <h1>Muzii Admin</h1>
        </div>
        <div class="nav-links">
            <a href="admin.php" class="nav-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="add-movie.php" class="nav-item"><i class="fa-solid fa-film"></i> Add Movie</a>
            <a href="manage-movies.php" class="nav-item active"><i class="fa-solid fa-list"></i> Manage Movies</a>
        </div>
    </div>
    <a href="../backend/logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="main">
    <h1>Edit Movie</h1>

    <form action="../backend/update-movie.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $movie['id']; ?>">

        <label>Movie Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($movie['title']); ?>" required>

        <label>Genre:</label>
        <div class="checkbox-container">
            <?php
            $genres = ["Action", "Comedy", "Drama", "Horror", "Thriller", "Romance", "Sci-Fi", "Fantasy", "Animation", "Documentary"];
            $selectedGenres = explode(", ", $movie['genre']);
            foreach ($genres as $g) {
                $checked = in_array($g, $selectedGenres) ? "checked" : "";
                echo "<label class='checkbox-option'><input type='checkbox' name='genre[]' value='$g' $checked> $g</label>";
            }
            ?>
        </div>

        <label>Duration:</label>
        <input type="text" name="duration" value="<?= htmlspecialchars($movie['duration']); ?>">

        <label>Release Date:</label>
        <input type="date" name="release_date" value="<?= htmlspecialchars($movie['release_date']); ?>">

        <label>Language:</label>
        <input type="text" name="language" value="<?= htmlspecialchars($movie['language']); ?>">

        <label>Rating:</label>
        <input type="text" name="rating" value="<?= htmlspecialchars($movie['rating']); ?>">

        <label>Description:</label>
        <textarea name="description" rows="5"><?= htmlspecialchars($movie['description']); ?></textarea>

        <label>Poster (Upload New to Replace):</label>
        <input type="file" name="poster" accept="image/*">
        <img src="../<?= htmlspecialchars($movie['poster']); ?>" alt="Poster" class="poster-preview">

        <label>Showtimes:</label>
        <div class="checkbox-container">
            <?php
            $times = ["09:00 AM", "09:30 AM", "10:00 AM", "10:30 AM", "11:00 AM", "11:30 AM","12:00 PM", "12:30 PM", "01:00 PM", "01:30 PM", "02:00 PM", "02:30 PM","03:00 PM", "03:30 PM", "04:00 PM", "04:30 PM", "05:00 PM", "05:30 PM","06:00 PM", "06:30 PM", "07:00 PM", "07:30 PM", "08:00 PM", "08:30 PM", "09:00 PM"];
            $selectedTimes = explode(", ", $movie['showtimes']);
            foreach ($times as $t) {
                $checked = in_array($t, $selectedTimes) ? "checked" : "";
                echo "<label class='checkbox-option'><input type='checkbox' name='showtimes[]' value='$t' $checked> $t</label>";
            }
            ?>
        </div>

        <label>Dates:</label>
        <input type="text" id="dates" name="dates" value="<?= htmlspecialchars($movie['dates']); ?>">

        <label>Trailer Link:</label>
        <input type="url" name="trailer_link" value="<?= htmlspecialchars($movie['trailer_link']); ?>">

        <label>Cast 1 Name:</label>
        <input type="text" name="cast1_name" value="<?= htmlspecialchars($movie['cast1_name']); ?>">

        <label>Cast 1 Image URL:</label>
        <input type="url" name="cast1_image" value="<?= htmlspecialchars($movie['cast1_image']); ?>">

        <label>Cast 2 Name:</label>
        <input type="text" name="cast2_name" value="<?= htmlspecialchars($movie['cast2_name']); ?>">

        <label>Cast 2 Image URL:</label>
        <input type="url" name="cast2_image" value="<?= htmlspecialchars($movie['cast2_image']); ?>">

        <!--  UPDATED FIELD: Separate Prices -->
        <label>Standard Seat Price (₹):</label>
        <input type="number" name="standard_price" value="<?= htmlspecialchars($movie['standard_price'] ?? ''); ?>" min="0" step="0.01" required>

        <label>Recliner Seat Price (₹):</label>
        <input type="number" name="recliner_price" value="<?= htmlspecialchars($movie['recliner_price'] ?? ''); ?>" min="0" step="0.01" required>

        <button type="submit">Update Movie</button>
    </form>
</div>

<script>
    flatpickr("#dates", {
        mode: "multiple",
        dateFormat: "Y-m-d",
        minDate: "today"
    });
</script>
</body>
</html>
