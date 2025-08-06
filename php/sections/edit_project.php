<?php
session_start();
include '../db.php';

if (!isset($_GET['id']) || !isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: projects.php");
    exit();
}

$project_id = $_GET['id'];
$email = $_SESSION['user_email'];

// Fetch project details
$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ? AND student_email = ?");
$stmt->bind_param('is', $project_id, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Project not found or you don't have permission to edit it.";
    exit();
}

$project = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $project_title = filter_input(INPUT_POST, 'project_title', FILTER_SANITIZE_STRING);
    $project_description = filter_input(INPUT_POST, 'project_description', FILTER_SANITIZE_STRING);
    $technology_used = filter_input(INPUT_POST, 'technology_used', FILTER_SANITIZE_STRING);
    $key_features = filter_input(INPUT_POST, 'key_features', FILTER_SANITIZE_STRING);
    $challenges_solutions = filter_input(INPUT_POST, 'challenges_solutions', FILTER_SANITIZE_STRING);
    $outcome = filter_input(INPUT_POST, 'outcome', FILTER_SANITIZE_STRING);
    $project_link = filter_input(INPUT_POST, 'project_link', FILTER_SANITIZE_URL);
    $duration = filter_input(INPUT_POST, 'duration', FILTER_SANITIZE_STRING);
    $team_size = filter_input(INPUT_POST, 'team_size', FILTER_SANITIZE_NUMBER_INT);

    // Handle file uploads
    $documentation = $project['documentation']; // Keep existing documentation if not updated
    if (!empty($_FILES['documentation']['name'][0])) {
        $documentation_files = [];
        $upload_dir = "../sections/projects/documentation/";
        foreach ($_FILES['documentation']['name'] as $key => $name) {
            $tmp_name = $_FILES['documentation']['tmp_name'][$key];
            $unique_name = uniqid() . '_' . $name;
            if (move_uploaded_file($tmp_name, $upload_dir . $unique_name)) {
                $documentation_files[] = $unique_name;
            }
        }
        $documentation = implode(',', $documentation_files);
    }

    $media = $project['media']; // Keep existing media if not updated
    if (isset($_FILES['media']['name']) && !empty($_FILES['media']['name'])) {
        $upload_dir = "../sections/projects/media/";
        $media_name = uniqid() . '_' . $_FILES['media']['name'];
        if (move_uploaded_file($_FILES['media']['tmp_name'], $upload_dir . $media_name)) {
            $media = $media_name;
        }
    }

    // Update project in database
    $update_stmt = $conn->prepare("UPDATE projects SET project_title = ?, project_description = ?, technology_used = ?, key_features = ?, challenges_solutions = ?, outcome = ?, project_link = ?, duration = ?, team_size = ?, documentation = ?, media = ? WHERE id = ? AND student_email = ?");
    $update_stmt->bind_param('ssssssssisssi', $project_title, $project_description, $technology_used, $key_features, $challenges_solutions, $outcome, $project_link, $duration, $team_size, $documentation, $media, $project_id, $email);

    if ($update_stmt->execute()) {
        header("Location: view_project.php?id=$project_id");
        exit();
    } else {
        $error_message = "Error updating project: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<!-- Rest of the HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project - BMS Institute of Technology and Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f0f2f5;
            color: #333;
        }
        .container {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin-top: 50px;
            margin-bottom: 50px;
        }
        h1 {
            color: #1a73e8;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }
        .form-label {
            font-weight: 600;
            color: #1a73e8;
        }
        .btn-custom {
            margin-top: 20px;
            border-radius: 30px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-edit me-3"></i>Edit Project</h1>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <?= $error_message ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="project_title" class="form-label">Project Title</label>
                <input type="text" class="form-control" id="project_title" name="project_title" value="<?= htmlspecialchars($project['project_title']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="project_description" class="form-label">Description</label>
                <textarea class="form-control" id="project_description" name="project_description" rows="4" required><?= htmlspecialchars($project['project_description']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="technology_used" class="form-label">Technology/Tools</label>
                <input type="text" class="form-control" id="technology_used" name="technology_used" value="<?= htmlspecialchars($project['technology_used']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="key_features" class="form-label">Key Features</label>
                <textarea class="form-control" id="key_features" name="key_features" rows="3" required><?= htmlspecialchars($project['key_features']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="challenges_solutions" class="form-label">Challenges/Solutions</label>
                <textarea class="form-control" id="challenges_solutions" name="challenges_solutions" rows="3" required><?= htmlspecialchars($project['challenges_solutions']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="outcome" class="form-label">Outcome/Impact</label>
                <textarea class="form-control" id="outcome" name="outcome" rows="3" required><?= htmlspecialchars($project['outcome']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="project_link" class="form-label">Project Link</label>
                <input type="url" class="form-control" id="project_link" name="project_link" value="<?= htmlspecialchars($project['project_link']) ?>">
            </div>
            <div class="mb-3">
                <label for="duration" class="form-label">Duration</label>
                <input type="text" class="form-control" id="duration" name="duration" value="<?= htmlspecialchars($project['duration']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="team_size" class="form-label">Team Size</label>
                <input type="number" class="form-control" id="team_size" name="team_size" value="<?= htmlspecialchars($project['team_size']) ?>" required>
            </div>


<div class="mb-3">
    <label for="documentation" class="form-label">Documentation (PDF or images)</label>
    <input type="file" class="form-control" id="documentation" name="documentation[]" multiple accept=".pdf,image/*">
    <small class="form-text text-muted">
        Current files:
        <?php
        $documentation_files = explode(',', $project['documentation']);
        foreach ($documentation_files as $file) {
            echo "<a href='$file' target='_blank'>" . basename($file) . "</a>, ";
        }
        ?>
    </small>
</div>

<div class="mb-3">
    <label for="media" class="form-label">Media (Video or image)</label>
    <input type="file" class="form-control" id="media" name="media" accept="video/*,image/*">
    <small class="form-text text-muted">
        Current file:
        <?php if (!empty($project['media'])): ?>
            <a href="<?= $project['media'] ?>" target="_blank"><?= basename($project['media']) ?></a>
        <?php else: ?>
            None
        <?php endif; ?>
    </small>
</div>
<div class="text-center">
                <button type="submit" class="btn btn-primary btn-custom">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
                <a href="view_project.php?id=<?= $project_id ?>" class="btn btn-secondary btn-custom ms-2">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
