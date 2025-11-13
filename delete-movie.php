<?php
include "db.php";
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM movies WHERE id = $id");
    echo "<script>alert('✅ Movie deleted successfully'); window.location.href='../admin/manage-movies.php';</script>";
} else {
    echo "<script>alert('❌ Invalid movie ID'); window.history.back();</script>";
}
?>
