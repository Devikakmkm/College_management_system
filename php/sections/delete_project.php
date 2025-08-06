<?php
session_start();
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $project_id = $_GET['id'];

    // Fetch project details
    $sql = "SELECT documentation, video FROM projects WHERE id = ? AND student_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('is', $project_id, $_SESSION['user_email']);
    $stmt->execute();
    $result = $stmt->get_result();
    $project = $result->fetch_assoc();

    if ($project) {
        // Delete files
        $documentation_paths = json_decode($project['documentation'], true) ?? [];
        foreach ($documentation_paths as $path) {
            if (file_exists($path)) unlink($path);
        }

        if ($project['video'] && file_exists($project['video'])) {
            unlink($project['video']);
        }

        // Delete database entry
        $sql = "DELETE FROM projects WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $project_id);
        if ($stmt->execute()) {
            echo "Project deleted successfully.";
        } else {
            echo "Error deleting project.";
        }
    } else {
        echo "Project not found or you are not authorized to delete this project.";
    }

    $stmt->close();
    $conn->close();
}
?>
