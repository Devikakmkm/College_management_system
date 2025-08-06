<?php
session_start();
include '../db.php';

function create_directory_if_not_exists($dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}

if (!isset($_SESSION['user_email']) || !isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$student_email = $_SESSION['user_email'];
$student_name = $_SESSION['user_name'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $field = $_POST['field'];
    $location = $_POST['location'];
    $organisation = $_POST['organisation'];
    $stipend_amount = $_POST['stipend_amount'];
    $role_responsibilities = $_POST['role_responsibilities'];
    $project_title = $_POST['title'];
    $project_description = $_POST['description'];
    $technology_used = $_POST['technology_tools'];
    $key_features = $_POST['key_features'];
    $challenges_solutions = $_POST['challenges_solutions'];
    $outcome = $_POST['outcome_impact'];
    $link = $_POST['project_link'];
    $duration = $_POST['duration'];
    $team_size = $_POST['team_size'];

    // Handle file uploads
    $documentation = '';
    $video = '';

    $doc_upload_dir = "internships/uploads/documentation/";
    $media_upload_dir = "internships/uploads/media/";
    create_directory_if_not_exists($doc_upload_dir);
    create_directory_if_not_exists($media_upload_dir);

    if (!empty($_FILES['documentation']['name'][0])) {
        $documentation_files = [];
        foreach ($_FILES['documentation']['name'] as $key => $name) {
            $tmp_name = $_FILES['documentation']['tmp_name'][$key];
            $unique_name = uniqid() . '_' . $name;
            move_uploaded_file($tmp_name, $doc_upload_dir . $unique_name);
            $documentation_files[] = $doc_upload_dir . $unique_name;
        }
        $documentation = implode(',', $documentation_files);
    }

    if (!empty($_FILES['media']['name'])) {
        $video_name = uniqid() . '_' . $_FILES['media']['name'];
        move_uploaded_file($_FILES['media']['tmp_name'], $media_upload_dir . $video_name);
        $video = $media_upload_dir . $video_name;
    }

    // Insert data into the internships table
    $sql = "INSERT INTO internships (
        student_email, student_name, type, field, location, organisation, stipend_amount,
        role_responsibilities, project_title, project_description, technology_used,
        key_features, challenges_solutions, outcome, link, duration, team_size,
        documentation, video, created_at
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssdssssssssisss",
        $student_email,
        $student_name,
        $type,
        $field,
        $location,
        $organisation,
        $stipend_amount,
        $role_responsibilities,
        $project_title,
        $project_description,
        $technology_used,
        $key_features,
        $challenges_solutions,
        $outcome,
        $link,
        $duration,
        $team_size,
        $documentation,
        $video
    );

    if ($stmt->execute()) {
        header("Location: internships.php");
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Internship - BMS Institute of Technology and Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            color: #333;
        }
        .container {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 50px;
            margin-bottom: 50px;
        }
        h1 {
            color: #0056b3;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-label {
            font-weight: bold;
            color: #495057;
        }
        .form-control, .form-select {
            border-radius: 8px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        .btn-primary {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .btn-primary:hover {
            background-color: #004494;
            border-color: #004494;
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-plus-circle me-2"></i>Add New Internship</h1>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label"><i class="fas fa-user me-2"></i>Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($student_name) ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($student_email) ?>" readonly>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="type" class="form-label"><i class="fas fa-project-diagram me-2"></i>Type of project</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="company">Through Company</option>
                        <option value="academics">Academics</option>
                        <option value="own">Own</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="field" class="form-label"><i class="fas fa-laptop-code me-2"></i>Field of project</label>
                    <select name="field" id="field" class="form-select" required>
                        <option value="IT">IT</option>
                        <option value="non-IT">Non-IT</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label"><i class="fas fa-map-marker-alt me-2"></i>Location/address</label>
                <input type="text" name="location" id="location" class="form-control" maxlength="200" required>
            </div>
            <div class="mb-3">
                <label for="organisation" class="form-label"><i class="fas fa-building me-2"></i>Organisation</label>
                <input type="text" name="organisation" id="organisation" class="form-control" maxlength="100" required>
            </div>
            <div class="mb-3">
                <label for="stipend_amount" class="form-label"><i class="fas fa-money-bill-wave me-2"></i>Stipend Amount</label>
                <input type="number" name="stipend_amount" id="stipend_amount" class="form-control" min="0" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="role_responsibilities" class="form-label"><i class="fas fa-tasks me-2"></i>Role/responsibilities</label>
                <textarea name="role_responsibilities" id="role_responsibilities" class="form-control" maxlength="500" required></textarea>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label"><i class="fas fa-heading me-2"></i>Project title</label>
                <input type="text" name="title" id="title" class="form-control" maxlength="200" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label"><i class="fas fa-align-left me-2"></i>Project description</label>
                <textarea name="description" id="description" class="form-control" maxlength="500" required></textarea>
            </div>
            <div class="mb-3">
                <label for="technology_tools" class="form-label"><i class="fas fa-tools me-2"></i>Technology/tools used</label>
                <textarea name="technology_tools" id="technology_tools" class="form-control" maxlength="300" required></textarea>
            </div>
            <div class="mb-3">
                <label for="key_features" class="form-label"><i class="fas fa-star me-2"></i>Key features/functionalities</label>
                <textarea name="key_features" id="key_features" class="form-control" maxlength="300" required></textarea>
            </div>
            <div class="mb-3">
                <label for="challenges_solutions" class="form-label"><i class="fas fa-puzzle-piece me-2"></i>Challenges and solutions</label>
                <textarea name="challenges_solutions" id="challenges_solutions" class="form-control" maxlength="300" required></textarea>
            </div>
            <div class="mb-3">
                <label for="outcome_impact" class="form-label"><i class="fas fa-chart-line me-2"></i>Outcome/impact</label>
                <textarea name="outcome_impact" id="outcome_impact" class="form-control" maxlength="200" required></textarea>
            </div>
            <div class="mb-3">
                <label for="project_link" class="form-label"><i class="fas fa-link me-2"></i>Link to the project (optional)</label>
                <input type="url" name="project_link" id="project_link" class="form-control">
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="duration" class="form-label"><i class="fas fa-clock me-2"></i>Duration</label>
                    <input type="text" name="duration" id="duration" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="team_size" class="form-label"><i class="fas fa-users me-2"></i>Team size</label>
                    <input type="number" name="team_size" id="team_size" class="form-control" min="1" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="documentation" class="form-label"><i class="fas fa-file-alt me-2"></i>Documentation (max 5 files, 10MB each)</label>
                <input type="file" name="documentation[]" id="documentation" class="form-control" multiple accept=".pdf,.doc,.docx" required>
            </div>
            <div class="mb-3">
                <label for="media" class="form-label"><i class="fas fa-photo-video me-2"></i>Sample video or picture (optional, max 5 minutes for video)</label>
                <input type="file" name="media" id="media" class="form-control" accept="video/*,image/*">
            </div>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Submit</button>
                <a href="internships.php" class="btn btn-secondary"><i class="fas fa-times me-2"></i>Cancel</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
