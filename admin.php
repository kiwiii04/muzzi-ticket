<?php 
session_start();
include "../backend/db.php";

error_reporting(0);
ini_set('display_errors', 0);

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.html");
    exit();
}

// Fetch live data from DB
$totalMovies = 0;
$totalUsers = 0;
$totalBookings = 0;

if ($result = $conn->query("SHOW TABLES LIKE 'movies'")) {
    if ($result->num_rows > 0) {
        $totalMovies = $conn->query("SELECT COUNT(*) AS total FROM movies")->fetch_assoc()['total'];
    }
}

if ($result = $conn->query("SHOW TABLES LIKE 'users'")) {
    if ($result->num_rows > 0) {
        $totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
    }
}

if ($result = $conn->query("SHOW TABLES LIKE 'bookings'")) {
    if ($result->num_rows > 0) {
        $totalBookings = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muzzi Tickets | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #0a0a16;
            color: #fff;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #141727;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 2px 0 10px rgba(0,0,0,0.5);
        }

        .sidebar .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #ff3c3c;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 80px;
        }

        .sidebar .logo i {
            font-size: 26px;
            color: #ff3c3c;
        }

        .menu a {
            display: flex;
            align-items: center;
            color: #ccc;
            text-decoration: none;
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 12px;
            transition: 0.3s;
            font-weight: 500;
            font-size: 16px;
        }

        .menu a i {
            margin-right: 12px;
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .menu a:hover,
        .menu a.active {
            background: #ff3c3c;
            color: #fff;
        }

        .logout {
            background: #ff3c3c;
            color: #fff;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .logout:hover {
            background: #e63e3e;
        }

        /* Main Content */
        .main {
            flex: 1;
            padding: 50px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 2rem;
            color: #ff3c3c;
            font-weight: 600;
        }

        .header span {
            font-size: 1.1rem;
            color: #ccc;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .card {
            background: #1b1f33;
            flex: 1 1 250px;
            padding: 30px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 0 15px rgba(255, 60, 60, 0.15);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .card h3 {
            font-size: 1rem;
            color: #bbb;
            margin-bottom: 12px;
        }

        .card p {
            font-size: 2.2rem;
            font-weight: 600;
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .cards {
                flex-direction: column;
            }
            .sidebar {
                width: 200px;
            }
            .header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <div class="logo">
                <i class="fa-solid fa-clapperboard"></i>
                <span>Muzzi Admin</span>
            </div>

            <div class="menu">
                <a href="admin.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                <a href="add-movie.php"><i class="fa-solid fa-film"></i> Add Movie</a>
                <a href="manage-movies.php"><i class="fa-solid fa-list"></i> Manage Movies</a>
                <a href="users.php"><i class="fa-solid fa-user"></i> Users</a>
                <a href="admin_bookings.php"><i class="fa-solid fa-ticket"></i> Bookings</a>
            </div>
        </div>
        <a href="../backend/logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?> </h1>
            <span>Muzzi Ticket's Admin Dashboard</span>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Movies</h3>
                <p><?php echo $totalMovies; ?></p>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo $totalUsers; ?></p>
            </div>
            <div class="card">
                <h3>Total Bookings</h3>
                <p><?php echo $totalBookings; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
