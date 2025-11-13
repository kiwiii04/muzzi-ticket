<?php
session_start();
include "db.php";

// Hide PHP errors from users (optional)
error_reporting(0);
ini_set('display_errors', 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "<script>alert('⚠️ Please fill in all fields.'); window.history.back();</script>";
        exit;
    }

    // Prepare the SQL query securely
    $query = "SELECT id, username, password, role FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        die("❌ SQL Error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        echo "<script>alert('❌ No account found with that email.'); window.history.back();</script>";
        exit;
    }

    $user = $res->fetch_assoc();

    // ✅ Verify password
    if (password_verify($password, $user['password'])) {
        // Store user info in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'admin') {
            echo "<script>alert('👑 Welcome Admin!'); window.location.href='../admin/admin.php';</script>";
        } else {
            echo "<script>alert('✅ Login successful!'); window.location.href='../movie.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Incorrect password.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
