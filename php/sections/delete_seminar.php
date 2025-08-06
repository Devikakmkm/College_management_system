<?php
session_start();
include '../php/db.php';

$id = $_GET['id'];
$user_email = $_SESSION['user_email'];

// Ensure only the author can delete
$sql = "DELETE FROM seminar_posts WHERE id = ? AND user_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $id, $user_email);

if ($stmt->execute()) {
    header("Location: view_seminars.php");
    exit;
} else {
    echo "Error deleting post!";
}
?>
