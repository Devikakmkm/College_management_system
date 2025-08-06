<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
// Create uploads directory if it doesn't exist
$upload_dir = "uploads/";
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}
include 'db.php'; // Include database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];
$user_name = $_SESSION['user_name'];
$role = $_SESSION['role'];

// Determine profile table based on role
$table = ($role === 'staff') ? 'staff_profile' : 'student_profile';

// Fetch profile details if they exist
$sql = "SELECT * FROM $table WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

$update_message = '';

// Save or Update Profile Details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect common data
    $upload_dir = "uploads/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $profile_picture = $_FILES['profile_picture']['name'];
        $unique_file_name = uniqid() . "_" . basename($profile_picture);
        $target_file = $upload_dir . $unique_file_name;

        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
            // File uploaded successfully
        } else {
            $update_message = "Sorry, there was an error uploading your file.";
        }
    } else {
        $unique_file_name = $profile['profile_picture'] ?? ''; // Keep existing picture if no new file is uploaded
    }

    if ($role === 'staff') {
        // Staff-specific fields
        $department = $_POST['department'];
        $position = $_POST['position'];

        if ($profile) {
           // Update existing profile
           $sql = "UPDATE $table SET name = ?, department = ?, position = ?, profile_picture = ? WHERE user_id = ?";
           $stmt = $conn->prepare($sql);
           $stmt->bind_param("ssssi", $user_name, $department, $position, $unique_file_name, $user_id);
       } else {
           // Insert new profile
           $sql = "INSERT INTO $table (user_id, email, name, department, position, profile_picture) VALUES (?, ?, ?, ?, ?, ?)";
           $stmt = $conn->prepare($sql);
           $stmt->bind_param("isssss", $user_id, $user_email, $user_name, $department, $position, $unique_file_name);
       }


    } elseif ($role === 'student') {
        // Student-specific fields
        $year = $_POST['year'];
        $course = $_POST['course'];
        $branch = $_POST['branch'];

        if ($profile) {
           // Update existing profile
           $sql = "UPDATE $table SET name = ?, year = ?, course = ?, branch = ?, profile_picture = ? WHERE user_id = ?";
           $stmt = $conn->prepare($sql);
           $stmt->bind_param("sssssi", $user_name, $year, $course, $branch, $unique_file_name, $user_id);
       } else {
           // Insert new profile
           $sql = "INSERT INTO $table (user_id, email, name, year, course, branch, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?)";
           $stmt = $conn->prepare($sql);
           $stmt->bind_param("issssss", $user_id, $user_email, $user_name, $year, $course, $branch, $unique_file_name);
       }

    }

    if ($stmt->execute()) {
        $update_message = "Profile updated successfully!";
        // Refresh profile data after update
        $refresh_sql = "SELECT * FROM $table WHERE user_id = ?";
        $refresh_stmt = $conn->prepare($refresh_sql);
        $refresh_stmt->bind_param("i", $user_id);
        $refresh_stmt->execute();
        $result = $refresh_stmt->get_result();
        $profile = $result->fetch_assoc();
    } else {
        $update_message = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - BMS Institute of Technology and Management</title>
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Include Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .profile-container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .profile-header {
            background-color: #007bff;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid #ffffff;
            margin-bottom: 20px;
            object-fit: cover;
        }
        .profile-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .profile-role {
            font-size: 18px;
            opacity: 0.8;
        }
        .profile-body {
            padding: 30px;
        }
        .profile-info {
            margin-bottom: 20px;
        }
        .info-label {
            font-weight: bold;
            color: #007bff;
        }
        .edit-btn {
            background-color: #28a745;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .edit-btn:hover {
            background-color: #218838;
        }
        #editForm {
            margin-top: 30px;
            border-top: 1px solid #dee2e6;
            padding-top: 30px;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <?php if (!empty($update_message)): ?>
            <div class="alert <?php echo strpos($update_message, 'Error') !== false ? 'alert-danger' : 'alert-success'; ?>" role="alert">
                <?php echo $update_message; ?>
            </div>
        <?php endif; ?>

        <div class="profile-header">
            <?php if ($profile && $profile['profile_picture']): ?>
                <img src="uploads/<?php echo htmlspecialchars($profile['profile_picture']); ?>" alt="Profile Picture" class="profile-img">
            <?php else: ?>
                <img src="uploads/default_profile.jpg" alt="Default Profile Picture" class="profile-img">
            <?php endif; ?>
            <div class="profile-name"><?php echo htmlspecialchars($user_name); ?></div>
            <div class="profile-role"><?php echo ucfirst($role); ?></div>
        </div>
        <div class="profile-body">
            <div class="profile-info">
                <p><span class="info-label"><i class="fas fa-keyboard"></i> Name:</span> <?php echo htmlspecialchars($user_name); ?></p>
                <p><span class="info-label"><i class="fas fa-envelope"></i> Email:</span> <?php echo htmlspecialchars($user_email); ?></p>
                <p><span class="info-label"><i class="fas fa-university"></i> Institute:</span> BMS Institute of Technology and Management</p>
                <?php if ($profile): ?>
                    <?php if ($role === 'staff'): ?>
                        <p><span class="info-label"><i class="fas fa-building"></i> Department:</span> <?php echo htmlspecialchars($profile['department']); ?></p>
                        <p><span class="info-label"><i class="fas fa-user-tie"></i> Position:</span> <?php echo htmlspecialchars($profile['position']); ?></p>
                    <?php elseif ($role === 'student'): ?>
                        <p><span class="info-label"><i class="fas fa-graduation-cap"></i> Year:</span> <?php echo htmlspecialchars($profile['year']); ?></p>
                        <p><span class="info-label"><i class="fas fa-book"></i> Course:</span> <?php echo htmlspecialchars($profile['course']); ?></p>
                        <p><span class="info-label"><i class="fas fa-code-branch"></i> Branch:</span> <?php echo htmlspecialchars($profile['branch']); ?></p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <button class="edit-btn" onclick="showEditForm()"><i class="fas fa-edit"></i> Edit Profile</button>
            <a href="http://localhost/cms/index.php" class="btn btn-secondary ms-2"><i class="fas fa-home"></i> Back to Home</a>

            <div id="editForm" style="display: none;">
                <h3 class="mb-4">Edit Profile</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="profile_picture" class="form-label">Profile Picture:</label>
                        <input type="file" name="profile_picture" id="profile_picture" class="form-control">
                    </div>

                    <?php if ($role === 'staff'): ?>
                        <div class="mb-3">
                            <label for="department" class="form-label">Department:</label>
                            <select name="department" id="department" class="form-select" required>
                                <?php
                                $departments = ['CSE', 'ISE', 'AIML', 'EEE', 'ECE', 'ETE', 'CV', 'ME', 'CSBS', 'MBA', 'MCA', 'OTHER'];
                                foreach ($departments as $dept) {
                                    $selected = ($profile && $profile['department'] === $dept) ? 'selected' : '';
                                    echo "<option value=\"$dept\" $selected>$dept</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="position" class="form-label">Position:</label>
                            <select name="position" id="position" class="form-select" required>
                                <?php
                                $positions = ['ASSISTANT PROF', 'PROF', 'LABORATORY', 'HOD', 'OTHER'];
                                foreach ($positions as $pos) {
                                    $selected = ($profile && $profile['position'] === $pos) ? 'selected' : '';
                                    echo "<option value=\"$pos\" $selected>$pos</option>";
                                }
                                ?>
                            </select>
                        </div>
                    <?php elseif ($role === 'student'): ?>
                        <div class="mb-3">
                            <label for="year" class="form-label">Year:</label>
                            <select name="year" id="year" class="form-select" required>
                                <?php
                                for ($i = 1; $i <= 4; $i++) {
                                    $selected = ($profile && $profile['year'] == $i) ? 'selected' : '';
                                    echo "<option value=\"$i\" $selected>$i</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="course" class="form-label">Course:</label>
                            <select name="course" id="course" class="form-select" required>
                                <?php
                                $courses = ['Btech', 'Mtech', 'MCA', 'MBA', 'OTHER'];
                                foreach ($courses as $course) {
                                    $selected = ($profile && $profile['course'] === $course) ? 'selected' : '';
                                    echo "<option value=\"$course\" $selected>$course</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="branch" class="form-label">Branch:</label>
                            <select name="branch" id="branch" class="form-select" required>
                                <?php
                                $branches = ['CSE', 'ISE', 'AIML', 'EEE', 'ECE', 'ETE', 'CV', 'ME', 'CSBS', 'OTHER'];
                                foreach ($branches as $branch) {
                                    $selected = ($profile && $profile['branch'] === $branch) ? 'selected' : '';
                                    echo "<option value=\"$branch\" $selected>$branch</option>";
                                }
                                ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                    <button type="button" class="btn btn-secondary" onclick="hideEditForm()"><i class="fas fa-times"></i> Cancel</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showEditForm() {
            document.getElementById('editForm').style.display = 'block';
        }

        function hideEditForm() {
            document.getElementById('editForm').style.display = 'none';
        }

        <?php if (!empty($update_message)): ?>
        // Show the edit form if there was an update attempt
        document.addEventListener('DOMContentLoaded', function() {
            showEditForm();
        });
        <?php endif; ?>
    </script>
</body>
</html>
