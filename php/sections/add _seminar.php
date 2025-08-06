<?php
session_start();
include '../php/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_name = $_SESSION['user_name']; // Name from session
    $user_email = $_SESSION['user_email']; // Email from session
    $title = $_POST['title'];
    $seminar_date = $_POST['seminar_date'];
    $seminar_time = $_POST['seminar_time'];
    $link = $_POST['link'];
    $content = $_POST['content'];

    // Insert post into database
    $stmt = $conn->prepare("INSERT INTO seminar_posts (user_name, user_email, title, seminar_date, seminar_time, link, content) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $user_name, $user_email, $title, $seminar_date, $seminar_time, $link, $content);

    if ($stmt->execute()) {
        header("Location: view_seminars.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Seminar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1 class="text-center">Add Seminar Post</h1>
    <form method="POST">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="seminar_date" class="form-label">Seminar Date</label>
            <input type="date" class="form-control" id="seminar_date" name="seminar_date" required>
        </div>
        <div class="mb-3">
            <label for="seminar_time" class="form-label">Seminar Time</label>
            <input type="time" class="form-control" id="seminar_time" name="seminar_time" required>
        </div>
        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" class="form-control" id="link" name="link">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Details</label>
            <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add Post</button>
    </form>
</div>
</body>
</html>
