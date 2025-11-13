<?php
session_start();
include "db.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Please log in to confirm booking."]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION['user_id'];
    $movie_id = intval($_POST['movie_id']);
    $seats = $_POST['seats'];
    $total = floatval($_POST['total']);
    $show_date = $_POST['show_date'];
    $show_time = $_POST['show_time'];

    $sql = "INSERT INTO bookings (user_id, movie_id, seats, total_amount, show_date, show_time)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisdss", $user_id, $movie_id, $seats, $total, $show_date, $show_time);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Booking saved successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>
