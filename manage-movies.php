<?php
session_start();
include "../backend/db.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.html");
    exit();
}

// Fetch all movies
$result = $conn->query("SELECT * FROM movies ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Movies | Muzii Admin</title>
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
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-radius: 12px; color: #c4c4c4; text-decoration: none; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #ff3c3c; color: #fff; }

        .logout-btn { background: #ff3c3c; color: #fff; text-decoration: none; text-align: center; padding: 14px 0; border-radius: 12px; }

        .main { flex: 1; margin-left: 280px; padding: 40px; }
        h1 { text-align: center; color: #ff3c3c; margin-bottom: 40px; }

        .search-bar { display: flex; justify-content: center; margin-bottom: 25px; }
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

        table {
            width: 100%;
            border-collapse: collapse;
            background: #141727;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(255, 60, 60, 0.15);
        }

        th, td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #1f2233;
        }

        th { background: #1b1f33; color: #ff3c3c; text-transform: uppercase; font-size: 14px; }
        td { color: #ddd; font-size: 15px; vertical-align: middle; }

        td img {
            width: 60px;
            height: 85px;
            border-radius: 6px;
            object-fit: cover;
        }

        .price-box {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .price-box span {
            font-size: 14px;
        }

        .standard-price { color: #ff4d4d; }
        .recliner-price { color: #00b85c; }

        .actions button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            margin-right: 10px;
            transition: 0.3s;
        }
        .actions .edit { color: #00bfff; }
        .actions .delete { color: #ff3c3c; }
        .actions button:hover { transform: scale(1.1); }

        .no-movies { text-align: center; font-size: 18px; color: #999; margin-top: 50px; }

        @media(max-width: 768px) {
            .main { padding: 20px; }
            table { font-size: 13px; }
            td img { width: 45px; height: 65px; }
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
                <a href="manage-movies.php" class="nav-item active"><i class="fa-solid fa-list"></i> Manage Movies</a>
                <a href="users.php" class="nav-item"><i class="fa-solid fa-user"></i> Users</a>
                <a href="admin_bookings.php" class="nav-item"><i class="fa-solid fa-ticket"></i> Bookings</a>
            </div>
        </div>
        <a href="../backend/logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <!-- Main -->
    <div class="main">
        <h1>Manage Movies</h1>

        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Search by title, genre, or language...">
        </div>

        <?php if ($result->num_rows > 0): ?>
            <table id="movieTable">
                <thead>
                    <tr>
                        <th>Poster</th>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Language</th>
                        <th>Duration</th>
                        <th>Rating</th>
                        <th>Prices (₹)</th>
                        <th>Showtimes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($movie = $result->fetch_assoc()): ?>
                        <tr>
                            <td><img src="../<?= htmlspecialchars($movie['poster']); ?>" alt="Poster"></td>
                            <td><?= htmlspecialchars($movie['title']); ?></td>
                            <td><?= htmlspecialchars($movie['genre']); ?></td>
                            <td><?= htmlspecialchars($movie['language']); ?></td>
                            <td><?= htmlspecialchars($movie['duration']); ?></td>
                            <td><?= htmlspecialchars($movie['rating']); ?></td>
                            
                            <!-- Updated Price Section -->
                            <td>
                                <div class="price-box">
                                    <span class="standard-price">Standard: ₹<?= htmlspecialchars($movie['standard_price']); ?></span>
                                    <span class="recliner-price">Recliner: ₹<?= htmlspecialchars($movie['recliner_price']); ?></span>
                                </div>
                            </td>

                            <td><?= htmlspecialchars($movie['showtimes']); ?></td>
                            <td class="actions">
                                <button class="edit" onclick="window.location.href='edit-movie.php?id=<?= $movie['id']; ?>'">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button class="delete" onclick="deleteMovie(<?= $movie['id']; ?>)">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-movies">No movies found. Add one to get started!</p>
        <?php endif; ?>
    </div>

    <script>
        //  Live Search
        const searchInput = document.getElementById("searchInput");
        const rows = document.querySelectorAll("#movieTable tbody tr");

        searchInput.addEventListener("keyup", function() {
            const query = this.value.toLowerCase();
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(query) ? "" : "none";
            });
        });

        //  Delete confirmation
        function deleteMovie(id) {
            if (confirm("Are you sure you want to delete this movie?")) {
                window.location.href = "../backend/delete-movie.php?id=" + id;
            }
        }
    </script>
</body>
</html>
