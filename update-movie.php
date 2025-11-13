<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    $genre = isset($_POST['genre']) ? implode(", ", $_POST['genre']) : "";
    $duration = trim($_POST['duration']);
    $release_date = $_POST['release_date'];
    $language = trim($_POST['language']);
    $rating = trim($_POST['rating']);
    $description = trim($_POST['description']);
    $showtimes = isset($_POST['showtimes']) ? implode(", ", $_POST['showtimes']) : "";
    $dates = trim($_POST['dates']);
    $trailer_link = trim($_POST['trailer_link']);
    $cast1_name = trim($_POST['cast1_name']);
    $cast1_image = trim($_POST['cast1_image']);
    $cast2_name = trim($_POST['cast2_name']);
    $cast2_image = trim($_POST['cast2_image']);
    
    // ✅ New fields for separate prices
    $standard_price = isset($_POST['standard_price']) ? floatval($_POST['standard_price']) : 0;
    $recliner_price = isset($_POST['recliner_price']) ? floatval($_POST['recliner_price']) : 0;

    // ✅ Handle poster upload
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["poster"]["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFile);
        $poster = "uploads/" . $fileName;
    } else {
        // Keep the old poster if no new one uploaded
        $getPoster = $conn->query("SELECT poster FROM movies WHERE id=$id");
        $poster = $getPoster->fetch_assoc()['poster'];
    }

    // ✅ Update query with both prices
    $sql = "UPDATE movies SET 
        title=?, genre=?, duration=?, release_date=?, language=?, rating=?, description=?, 
        poster=?, showtimes=?, dates=?, trailer_link=?, cast1_name=?, cast1_image=?, 
        cast2_name=?, cast2_image=?, standard_price=?, recliner_price=? 
        WHERE id=?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("<script>alert('❌ SQL Error: " . $conn->error . "'); window.history.back();</script>");
    }

    // ✅ Bind all parameters (17 total)
    $stmt->bind_param(
        "sssssssssssssssddi",
        $title, $genre, $duration, $release_date, $language, $rating, $description,
        $poster, $showtimes, $dates, $trailer_link, $cast1_name, $cast1_image,
        $cast2_name, $cast2_image, $standard_price, $recliner_price, $id
    );

    if ($stmt->execute()) {
        echo "<script>alert('✅ Movie updated successfully!'); window.location.href='../admin/manage-movies.php';</script>";
    } else {
        echo "<script>alert('❌ Update failed: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
