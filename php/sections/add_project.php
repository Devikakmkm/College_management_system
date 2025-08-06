<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_email'])) {
    header('Location: ../../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_email = $_SESSION['user_email'];
    $student_name = $_SESSION['user_name'];

    $type = $_POST['type'];
    $field = $_POST['field'];
    $project_title = $_POST['project_title'];
    $project_description = $_POST['project_description'];
    $technology_used = $_POST['technology_used'];
    $key_features = $_POST['key_features'];
    $challenges_solutions = $_POST['challenges_solutions'];
    $outcome = $_POST['outcome'];
    $link = $_POST['link'];
    $duration = $_POST['duration'];
    $team_size = $_POST['team_size'];

    $documentation_paths = [];
    $media_paths = [];

    // Handle documentation files
    if (!empty($_FILES['documentation']['name'][0])) {
        $doc_dir = 'sections/projects/documentation/';
        foreach ($_FILES['documentation']['name'] as $key => $filename) {
            $file_tmp = $_FILES['documentation']['tmp_name'][$key];
            $file_error = $_FILES['documentation']['error'][$key];
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if ($file_error === UPLOAD_ERR_OK && $file_ext === 'pdf') {
                $new_filename = uniqid() . "_$filename";
                $destination = "../../" . $doc_dir . $new_filename;

                if (!is_dir("../../" . $doc_dir)) {
                    mkdir("../../" . $doc_dir, 0777, true);
                }

                if (move_uploaded_file($file_tmp, $destination)) {
                    $documentation_paths[] = $doc_dir . $new_filename; // Store relative path
                } else {
                    echo "Failed to move file $filename to $destination.<br>";
                }
            } else {
                echo "Error uploading file $filename (Error Code: $file_error). Only PDF files are allowed.<br>";
            }
        }
    }

    // Handle media files (images/videos)
    if (!empty($_FILES['media']['name'][0])) {
        $media_dir = 'sections/projects/media/';
        foreach ($_FILES['media']['name'] as $key => $filename) {
            $file_tmp = $_FILES['media']['tmp_name'][$key];
            $file_error = $_FILES['media']['error'][$key];
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if ($file_error === UPLOAD_ERR_OK && in_array($file_ext, ['mp4', 'mov', 'jpg', 'png'])) {
                $new_filename = uniqid() . "_$filename";
                $destination = "../../" . $media_dir . $new_filename;

                if (!is_dir("../../" . $media_dir)) {
                    mkdir("../../" . $media_dir, 0777, true);
                }

                if (move_uploaded_file($file_tmp, $destination)) {
                    $media_paths[] = $media_dir . $new_filename; // Store relative path
                } else {
                    echo "Failed to move file $filename to $destination.<br>";
                }
            } else {
                echo "Error uploading file $filename (Error Code: $file_error). Allowed types: mp4, mov, jpg, png.<br>";
            }
        }
    }

    // Convert documentation and media paths to JSON for storage
    $documentation_json = json_encode($documentation_paths);
    $media_json = json_encode($media_paths);

    $sql = "INSERT INTO projects (student_email, student_name, type, field, project_title, project_description, technology_used, key_features, challenges_solutions, outcome, link, duration, team_size, documentation, video)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        'ssssssssssssiss',
        $student_email,
        $student_name,
        $type,
        $field,
        $project_title,
        $project_description,
        $technology_used,
        $key_features,
        $challenges_solutions,
        $outcome,
        $link,
        $duration,
        $team_size,
        $documentation_json,
        $media_json
    );

    if ($stmt->execute()) {
        header('Location: projects.php');
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
        }

        .btn {
            width: 100%;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center mb-4">Add New Project</h1>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="type">Project Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="company">Company</option>
                <option value="placement">Placement</option>
                <option value="academics">Academics</option>
            </select>
        </div>
        <div class="form-group">
            <label for="field">Field</label>
            <select name="field" id="field" class="form-control" required>
                <option value="IT">IT</option>
                <option value="non-IT">Non-IT</option>
            </select>
        </div>
        <div class="form-group">
            <label for="project_title">Project Title</label>
            <input type="text" name="project_title" id="project_title" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="project_description">Project Description</label>
            <textarea name="project_description" id="project_description" rows="4" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label for="technology_used">Technology Used</label>
            <textarea name="technology_used" id="technology_used" rows="2" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label for="key_features">Key Features</label>
            <textarea name="key_features" id="key_features" rows="2" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label for="challenges_solutions">Challenges and Solutions</label>
            <textarea name="challenges_solutions" id="challenges_solutions" rows="3" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label for="outcome">Outcome</label>
            <textarea name="outcome" id="outcome" rows="2" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label for="link">Project Link (Optional)</label>
            <input type="url" name="link" id="link" class="form-control">
        </div>
        <div class="form-group">
            <label for="duration">Duration</label>
            <input type="text" name="duration" id="duration" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="team_size">Team Size</label>
            <input type="number" name="team_size" id="team_size" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="documentation">Documentation (PDF Only)</label>
            <input type="file" name="documentation[]" id="documentation" class="form-control" multiple>
        </div>
        <div class="form-group">
            <label for="media">Media (Images/Videos)</label>
            <input type="file" name="media[]" id="media" class="form-control" multiple>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Submit Project</button>
    </form>
</div>
</body>
</html>
