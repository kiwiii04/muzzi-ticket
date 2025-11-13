<?php
session_start();
include "backend/db.php";

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: log.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current user data
$query = "SELECT username, email, location FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update user details if form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);
    $new_location = trim($_POST['location']);

    if (!empty($new_username) && !empty($new_email)) {
        $update = "UPDATE users SET username=?, email=?, location=? WHERE id=?";
        $stmt = $conn->prepare($update);
        $stmt->bind_param("sssi", $new_username, $new_email, $new_location, $user_id);
        $stmt->execute();

        // Update session username so navbar updates
        $_SESSION['user_name'] = $new_username;

        echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
        exit;
    } else {
        echo "<script>alert(' Name and Email cannot be empty.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Profile | CineVerse</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #0a0a16, #141727);
    font-family: 'Poppins', sans-serif;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Back Button */
.back-btn {
    position: absolute;
    top: 25px;
    left: 25px;
    background: #ff3c3c;
    color: white;
    padding: 10px 14px;
    border-radius: 50%;
    text-decoration: none;
    font-size: 18px;
    transition: 0.3s ease;
    box-shadow: 0 0 8px rgba(255, 60, 60, 0.4);
}

.back-btn:hover {
    background: #e63939;
    transform: scale(1.1);
}

.container {
    background: #1b1f33;
    padding: 40px;
    border-radius: 16px;
    width: 400px;
    box-shadow: 0 0 20px rgba(255, 60, 60, 0.2);
    text-align: center;
    position: relative;
}

h2 {
    color: #ff3c3c;
    margin-bottom: 30px;
    text-align: center;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    text-align: left;
}

label {
    font-weight: 500;
}

input {
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #2a2f47;
    color: white;
}

input:focus {
    outline: 2px solid #ff3c3c;
}

button {
    background: #ff3c3c;
    border: none;
    padding: 12px;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

button:hover {
    background: #e63939;
}

.logout-btn {
    display: block;
    text-align: center;
    margin-top: 25px;
    background: #e63939;
    padding: 10px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    transition: 0.3s ease;
}

.logout-btn:hover {
    background: #c72e2e;
    transform: translateY(-2px);
}
</style>
</head>

<body>

    <!-- Back Button -->
    <a href="movie.php" class="back-btn" title="Back">
        <i class="fa-solid fa-arrow-left"></i>
    </a>

    <div class="container">
        <h2><i class="fa-solid fa-user"></i> Edit Profile</h2>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($user['location']) ?>" placeholder="e.g. Mumbai, India">

            <button type="submit">Save Changes</button>
        </form>

        <a href="backend/logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</body>
</html>
