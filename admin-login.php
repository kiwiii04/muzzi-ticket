<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // ✅ Use the correct table name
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

    // ✅ Check if the user is admin
    if ($user['role'] !== 'admin') {
        echo "<script>alert('⚠️ You are not authorized as Admin.'); window.history.back();</script>";
        exit;
    }

    // ✅ Verify password
    if (password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['username'];

        echo "<script>alert('👑 Welcome Admin!'); window.location.href='../admin/admin.php';</script>";
    } else {
        echo "<script>alert('❌ Incorrect password.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
