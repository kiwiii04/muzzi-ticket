<?php 
session_start();
include "../backend/db.php";
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | Muzii Admin</title>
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

        /* Sidebar */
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
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.5);
        }

        .logo {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 10px;
            margin-bottom: 50px;
        }

        .logo i { font-size: 38px; color: #ff3c3c; transform: translateY(2px); }
        .logo h1 { font-size: 26px; color: #ff3c3c; font-weight: 700; }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 12px;
            color: #c4c4c4;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s ease;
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
            font-size: 16px;
            font-weight: 600;
            padding: 14px 0;
            border-radius: 12px;
            transition: 0.3s ease;
        }

        .logout-btn:hover { background: #e63939; }

        /* Main */
        .main {
            flex: 1;
            padding: 40px;
            margin-left: 280px;
        }

        h1 {
            text-align: center;
            color: #ff3c3c;
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 600;
        }

        .search-bar {
            width: 100%;
            max-width: 600px;
            margin: 0 auto 25px;
            display: flex;
            justify-content: center;
        }

        .search-bar input {
            width: 100%;
            padding: 12px 20px;
            border-radius: 30px;
            border: none;
            outline: none;
            background: #1b1f33;
            color: #fff;
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #141727;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(255, 60, 60, 0.1);
        }

        th, td {
            padding: 18px;
            text-align: left;
        }

        th {
            background: #1b1f33;
            color: #ff3c3c;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 14px;
        }

        tr:nth-child(even) { background: #181b2e; }
        tr:hover { background: rgba(255, 60, 60, 0.05); }

        td { font-size: 15px; color: #e0e0e0; }

        .action-btns {
            display: flex;
            gap: 15px;
        }

        .delete-btn {
            color: #ff3c3c;
            cursor: pointer;
            font-size: 18px;
            transition: 0.3s;
        }

        .delete-btn:hover {
            color: #ff6b6b;
        }

        .no-data {
            text-align: center;
            color: #aaa;
            padding: 25px;
            font-size: 16px;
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
                <a href="users.php" class="nav-item active"><i class="fa-solid fa-user"></i> Users</a>
                <a href="admin_bookings.php" class="nav-item"><i class="fa-solid fa-ticket"></i> Bookings</a>
            </div>
        </div>
        <a href="../backend/logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <!-- Main -->
    <div class="main">
        <h1>Manage Users</h1>

        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Search by name or email...">
        </div>

        <table id="userTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM users ORDER BY id DESC";
                $result = $conn->query($query);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>" . htmlspecialchars($row['username']) . "</td>
                            <td>" . htmlspecialchars($row['email']) . "</td>
                            <td>" . htmlspecialchars($row['phone'] ?? '-') . "</td>
                            <td>" . htmlspecialchars($row['created_at'] ?? '-') . "</td>
                            <td class='action-btns'>
                                <a href='../backend/delete-user.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this user?\")' class='delete-btn'><i class='fa-solid fa-trash'></i></a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='no-data'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Search filter
        const searchInput = document.getElementById("searchInput");
        const tableRows = document.querySelectorAll("#userTable tbody tr");

        searchInput.addEventListener("keyup", () => {
            const search = searchInput.value.toLowerCase();
            tableRows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();
                row.style.display = (name.includes(search) || email.includes(search)) ? "" : "none";
            });
        });
    </script>

</body>
</html>
