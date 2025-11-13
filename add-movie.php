<?php
include "db.php"; // connect to DB

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // collect data safely
    $title = trim($_POST['title']);
    $genre = isset($_POST['genre']) ? implode(", ", $_POST['genre']) : ''; // multi-select fix
    $duration = trim($_POST['duration']);
    $release_date = $_POST['release_date'];
    $language = trim($_POST['language']);
    $rating = trim($_POST['rating']);
    $description = trim($_POST['description']);

    // FIXED: showtimes is an ARRAY
    $showtimes = isset($_POST['showtimes']) ? implode(", ", $_POST['showtimes']) : '';

    $dates = trim($_POST['dates']);
    $trailer_link = trim($_POST['trailer_link']);
    $cast1_name = trim($_POST['cast1_name']);
    $cast1_image = trim($_POST['cast1_image']);
    $cast2_name = trim($_POST['cast2_name']);
    $cast2_image = trim($_POST['cast2_image']);

    // handle image upload
    $poster = "";
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["poster"]["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES["poster"]["tmp_name"], $targetFile);
        $poster = "uploads/" . $fileName;
    }

    // prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO movies 
        (title, genre, duration, release_date, language, rating, description, poster, showtimes, dates, trailer_link, cast1_name, cast1_image, cast2_name, cast2_image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("<script>alert(' SQL Error: " . $conn->error . "'); window.history.back();</script>");
    }

    // bind parameters
    $stmt->bind_param(
        "sssssssssssssss",
        $title,
        $genre,
        $duration,
        $release_date,
        $language,
        $rating,
        $description,
        $poster,
        $showtimes,   
        $dates,
        $trailer_link,
        $cast1_name,
        $cast1_image,
        $cast2_name,
        $cast2_image
    );

    // execute
    if ($stmt->execute()) {
        echo "<script>alert(' Movie added successfully!'); window.location.href='../admin/add-movie.php';</script>";
    } else {
        echo "<script>alert(' Error: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
