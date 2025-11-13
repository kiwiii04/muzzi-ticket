<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $dob = trim($_POST['dob']);
    $password = $_POST['password'];
    $role = 'user'; // default role

    if (!$fullname || !$username || !$email || !$phone || !$dob || !$password) {
        die("⚠️ Please fill in all fields.");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        echo "<script>alert('❌ Email already exists. Please login.'); window.history.back();</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (fullname, username, email, phone, dob, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("❌ SQL Error: " . $conn->error);
        }

        $stmt->bind_param("sssssss", $fullname, $username, $email, $phone, $dob, $hashedPassword, $role);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Signup successful! Please login.'); window.location.href='../log.html';</script>";
        } else {
            echo "❌ Error: " . $stmt->error;
        }
    }
    $stmt->close();
    $check->close();
    $conn->close();
}
?>
