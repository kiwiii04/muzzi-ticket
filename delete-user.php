<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM users WHERE id = $id";
    if ($conn->query($query)) {
        echo "<script>alert('✅ User deleted successfully'); window.location.href='../admin/users.php';</script>";
    } else {
        echo "<script>alert('❌ Error deleting user'); window.history.back();</script>";
    }
}
$conn->close();
?>
