<?php
session_start();
include '../db.php';

$doc_path = '/xampp/htdocs/cms/php/sections/internships/uploads/documentation/';
$media_path = '/xampp/htdocs/cms/php/sections/internships/uploads/media/';

// Check if the user is authenticated
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$student_email = $_SESSION['user_email'];
$internship_id = $_GET['id'] ?? '';

if (empty($internship_id)) {
    echo "Error: No internship ID provided.";
    exit();
}

// Fetch the current internship details
$query = "SELECT * FROM internships WHERE id = ? AND student_email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("is", $internship_id, $student_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Error: Internship not found.";
    exit();
}

$internship = $result->fetch_assoc();

// Handle file deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_file'])) {
    $file_type = $_POST['file_type'] ?? '';
    $file_name = $_POST['file_name'] ?? '';

    if (!empty($file_type) && !empty($file_name)) {
        if ($file_type == 'documentation') {
            $file_path = $doc_path . $file_name;
            $column = 'documentation';
        } elseif ($file_type == 'video') {
            $file_path = $media_path . $file_name;
            $column = 'video';
        } else {
            echo "Error: Invalid file type.";
            exit();
        }

        if (file_exists($file_path)) {
            if (unlink($file_path)) {
                // Remove the file from the database
                if ($file_type == 'documentation') {
                    $existing_files = explode(',', $internship[$column]);
                    $updated_files = array_diff($existing_files, [$file_name]);
                    $updated_files_string = implode(',', $updated_files);
                } else {
                    $updated_files_string = '';
                }

                $update_query = "UPDATE internships SET $column = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("si", $updated_files_string, $internship_id);
                $update_stmt->execute();

                // Refresh the internship data
                $stmt->execute();
                $result = $stmt->get_result();
                $internship = $result->fetch_assoc();

                header("Location: edit_internship.php?id=$internship_id&success=1");
                exit();
            } else {
                echo "Error: Failed to delete the file.";
            }
        } else {
            echo "Error: File not found at path: $file_path";
        }
    }
}

// Handle form submission for editing internship details
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_internship'])) {
    $type = $_POST['type'];
    $field = $_POST['field'];
    $location = $_POST['location'];
    $organisation = $_POST['organisation'];
    $stipend_amount = $_POST['stipend_amount'];
    $role_responsibilities = $_POST['role_responsibilities'];
    $project_title = $_POST['project_title'];
    $project_description = $_POST['project_description'];
    $technology_used = $_POST['technology_used'];
    $key_features = $_POST['key_features'];
    $challenges_solutions = $_POST['challenges_solutions'];
    $outcome = $_POST['outcome'];
    $link = $_POST['link'];
    $duration = $_POST['duration'];
    $team_size = $_POST['team_size'];

    // Handle file uploads
    // Handle file uploads for documentation
    $documentation = $internship['documentation'] ?? ''; // Fetch existing documentation from DB
$uploaded_files = []; // Array to store new file paths

// Check if files are uploaded
if (isset($_FILES['documentation']) && !empty($_FILES['documentation']['name'][0])) {
    foreach ($_FILES['documentation']['name'] as $key => $file_name) {
        // Generate a unique file name to avoid conflicts
        $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file_name);
        $target_file = $doc_path . $file_name; // Full path to save the file

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES['documentation']['tmp_name'][$key], $target_file)) {
            $uploaded_files[] = $target_file; // Save the full file path
        } else {
            echo "Error: Failed to upload file: $file_name";
        }
    }
}

// Merge existing files with new ones
$existing_files = !empty($documentation) ? explode(',', $documentation) : [];
$all_files = array_merge($existing_files, $uploaded_files);

// Remove duplicates and prepare for database update
$documentation = implode(',', array_filter(array_unique($all_files)));

// Update the database with the new documentation paths
$update_query = "UPDATE internships SET documentation = ? WHERE id = ?";
$update_stmt = $conn->prepare($update_query);
$update_stmt->bind_param("si", $documentation, $internship_id);

if (!$update_stmt->execute()) {
    echo "Error updating documentation: " . $conn->error;
}




    $video = $internship['video'];
    if (isset($_FILES['video']) && !empty($_FILES['video']['name'])) {
        $video = basename($_FILES['video']['name']);
        $target_file = $media_path . $video;
        if (move_uploaded_file($_FILES['video']['tmp_name'], $target_file)) {
            // File uploaded successfully
        } else {
            echo "Error: Failed to upload video file.";
        }
    }

    // Update internship details in the database
    $update_query = "UPDATE internships SET
    type = ?, field = ?, location = ?, organisation = ?, stipend_amount = ?, role_responsibilities = ?,
    project_title = ?, project_description = ?, technology_used = ?, key_features = ?, challenges_solutions = ?,
    outcome = ?, link = ?, duration = ?, team_size = ?, documentation = ?, video = ?
    WHERE id = ?";

$update_stmt = $conn->prepare($update_query);
$update_stmt->bind_param(
    "sssssdsssssssssisi",
    $type, $field, $location, $organisation, $stipend_amount, $role_responsibilities,
    $project_title, $project_description, $technology_used, $key_features, $challenges_solutions,
    $outcome, $link, $duration, $team_size, $documentation, $video, $internship_id
);

if ($update_stmt->execute()) {
    header("Location: edit_internship.php?id=$internship_id&success=1");
    exit();
} else {
    $error = "Error updating internship: " . $conn->error;
}

}

// Fetch the updated internship details
$stmt->execute();
$result = $stmt->get_result();
$internship = $result->fetch_assoc();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Internship</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Edit Internship</h1>
    <?php
    $doc_count = !empty($internship['documentation']) ? count(array_filter(explode(',', $internship['documentation']))) : 0;
    $video_count = !empty($internship['video']) ? 1 : 0;
    ?>
    <p>Number of documentation files: <?= $doc_count ?></p>
    <p>Number of video files: <?= $video_count ?></p>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Internship updated successfully.</div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="type" class="form-label">Type of Project</label>
            <select name="type" id="type" class="form-select" required>
                <option value="company" <?= $internship['type'] == 'company' ? 'selected' : '' ?>>Through Company</option>
                <option value="academics" <?= $internship['type'] == 'academics' ? 'selected' : '' ?>>Academics</option>
                <option value="own" <?= $internship['type'] == 'own' ? 'selected' : '' ?>>Own</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="field" class="form-label">Field of project</label>
            <select name="field" id="field" class="form-select" required>
                <option value="IT" <?= $internship['field'] === 'IT' ? 'selected' : '' ?>>IT</option>
                <option value="non-IT" <?= $internship['field'] === 'non-IT' ? 'selected' : '' ?>>Non-IT</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location/address</label>
            <input type="text" name="location" id="location" class="form-control" value="<?= htmlspecialchars($internship['location']) ?>" maxlength="200" required>
        </div>

        <div class="mb-3">
            <label for="organisation" class="form-label">Organisation</label>
            <input type="text" name="organisation" id="organisation" class="form-control" value="<?= htmlspecialchars($internship['organisation']) ?>" maxlength="100" required>
        </div>

        <div class="mb-3">
            <label for="stipend_amount" class="form-label">Stipend Amount</label>
            <input type="number" name="stipend_amount" id="stipend_amount" class="form-control" value="<?= htmlspecialchars($internship['stipend_amount']) ?>" min="0" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="role_responsibilities" class="form-label">Role/responsibilities</label>
            <textarea name="role_responsibilities" id="role_responsibilities" class="form-control" maxlength="500" required><?= htmlspecialchars($internship['role_responsibilities']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="project_title" class="form-label">Project title</label>
            <input type="text" name="project_title" id="project_title" class="form-control" value="<?= htmlspecialchars($internship['project_title']) ?>" maxlength="200" required>
        </div>

        <div class="mb-3">
            <label for="project_description" class="form-label">Project description</label>
            <textarea name="project_description" id="project_description" class="form-control" maxlength="500" required><?= htmlspecialchars($internship['project_description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="technology_used" class="form-label">Technology/tools used</label>
            <textarea name="technology_used" id="technology_used" class="form-control" maxlength="300" required><?= htmlspecialchars($internship['technology_used']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="key_features" class="form-label">Key features/functionalities</label>
            <textarea name="key_features" id="key_features" class="form-control" maxlength="300" required><?= htmlspecialchars($internship['key_features']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="challenges_solutions" class="form-label">Challenges and solutions</label>
            <textarea name="challenges_solutions" id="challenges_solutions" class="form-control" maxlength="300" required><?= htmlspecialchars($internship['challenges_solutions']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="outcome" class="form-label">Outcome/impact</label>
            <textarea name="outcome" id="outcome" class="form-control" maxlength="200" required><?= htmlspecialchars($internship['outcome']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="link" class="form-label">Link to the project (optional)</label>
            <input type="url" name="link" id="link" class="form-control" value="<?= htmlspecialchars($internship['link']) ?>">
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration</label>
            <input type="text" name="duration" id="duration" class="form-control" value="<?= htmlspecialchars($internship['duration']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="team_size" class="form-label">Team size</label>
            <input type="number" name="team_size" id="team_size" class="form-control" value="<?= htmlspecialchars($internship['team_size']) ?>" min="1" required>
        </div>

        <div class="mb-3">
           <label for="documentation" class="form-label">Documentation</label>
           <?php
           $documentation_files = !empty($internship['documentation']) ? explode(',', $internship['documentation']) : [];
           if (!empty($documentation_files)) {
               foreach ($documentation_files as $doc):
                   if (!empty($doc) && file_exists($doc)): ?>
                       <div>
                           <a href="<?= htmlspecialchars(str_replace('/xampp/htdocs', '', $doc)) ?>" target="_blank"><?= basename($doc) ?></a>
                           <form method="POST" style="display:inline;">
                               <button type="submit" name="delete_file" value="1" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this file?');">Delete</button>
                               <input type="hidden" name="file_path" value="<?= htmlspecialchars($doc) ?>">
                           </form>
                       </div>
                   <?php endif;
               endforeach;
           } else {
               echo "<p>No documentation files uploaded</p>";
           }
           ?>
           <input type="file" name="documentation[]" class="form-control mt-2" multiple accept=".pdf,.doc,.docx">
       </div>


        <div class="mb-3">
            <label for="video" class="form-label">Video</label>
            <?php if (!empty($internship['video']) && file_exists($media_path . basename($internship['video']))): ?>
                <div>
                    <a href="/cms/php/sections/internships/uploads/media/<?= htmlspecialchars(basename($internship['video'])) ?>" target="_blank">View Video</a>
                    <button type="submit" name="delete_file" value="1" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this file?');">Delete</button>
                    <input type="hidden" name="file_type" value="video">
                    <input type="hidden" name="file_name" value="<?= htmlspecialchars(basename($internship['video'])) ?>">
                </div>
            <?php else: ?>
                <p>No video uploaded</p>
            <?php endif; ?>
            <input type="file" name="video" class="form-control mt-2" accept="video/*">
        </div>

        <button type="submit" name="update_internship" class="btn btn-primary">Update Internship</button>
        <a href="internships.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
