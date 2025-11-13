<?php
session_start();
include "backend/db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

if (!isset($_POST['booking_id'])) {
    echo json_encode(["status" => "error", "message" => "No booking ID provided"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$booking_id = intval($_POST['booking_id']);

$query = "DELETE FROM bookings WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $booking_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
