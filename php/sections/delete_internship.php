<?php
session_start();
include '../db.php';

if ($_SESSION['role'] !== 'student') {
    header("Location: internships.php");
    exit();
}

if (isset($_GET['id'])) {
    $internship_id = $_GET['id'];
    $student_email = $_SESSION['user_email'];

    // Check if the internship belongs to the logged-in student
    $stmt = $conn->prepare("SELECT * FROM internships WHERE id = ? AND student_email = ?");
    $stmt->bind_param('is', $internship_id, $student_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Delete the internship
        $delete_stmt = $conn->prepare("DELETE FROM internships WHERE id = ?");
        $delete_stmt->bind_param('i', $internship_id);
        if ($delete_stmt->execute()) {
            header("Location: internships.php?message=Internship deleted successfully");
            exit();
        } else {
            echo "Error deleting internship.";
        }
    } else {
        echo "Unauthorized action. You can only delete your own internships.";
    }
} else {
    echo "Invalid request.";
}
?>
