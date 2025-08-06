<?php
session_start();
include '../php/db.php';

// Fetch all users from student_profile
$sql_students = "SELECT id, name, email, year, course, branch, institute FROM student_profile";
$result_students = $conn->query($sql_students);

// Check if query returns any results
if (!$result_students) {
    die("Error fetching student data: " . $conn->error);
}
$students = $result_students->fetch_all(MYSQLI_ASSOC);

// Fetch all users from staff_profile
$sql_staff = "SELECT id, name, email, department, position, institute FROM staff_profile";
$result_staff = $conn->query($sql_staff);

// Check if query returns any results
if (!$result_staff) {
    die("Error fetching staff data: " . $conn->error);
}
$staff = $result_staff->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>People - User List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .user-card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .user-name {
            font-weight: bold;
            color: #007bff;
        }
        .user-email {
            color: #6c757d;
        }
        .back-to-home {
            margin-top: 20px;
            text-align: right;
        }
        .back-to-home a {
            text-decoration: none;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }
        .back-to-home a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h1 class="mb-4 text-center">People - User List</h1>

    <!-- Back to Home Button -->
    <div class="back-to-home">
        <a href="../index.php"><i class="fas fa-home me-2"></i>Back to Home</a>
    </div>

    <!-- Student List -->
    <h2 class="mt-5">Students</h2>
    <div class="row g-4">
        <?php if (count($students) == 0) : ?>
            <p class="text-center">No students found in the database.</p>
        <?php else : ?>
            <?php foreach ($students as $student) : ?>
                <div class="col-md-4">
                    <div class="card user-card">
                        <div class="card-body">
                            <h5 class="user-name">
                                <?= !empty($student['name']) ? htmlspecialchars($student['name']) : 'Name not available' ?>
                            </h5>
                            <p class="user-email"><?= htmlspecialchars($student['email']) ?></p>
                            <p><strong>Course:</strong> <?= htmlspecialchars($student['course']) ?></p>
                            <p><strong>Branch:</strong> <?= htmlspecialchars($student['branch']) ?></p>
                            <p><strong>Institute:</strong> <?= htmlspecialchars($student['institute']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Staff List -->
    <h2 class="mt-5">Staff</h2>
    <div class="row g-4">
        <?php if (count($staff) == 0) : ?>
            <p class="text-center">No staff found in the database.</p>
        <?php else : ?>
            <?php foreach ($staff as $staff_member) : ?>
                <div class="col-md-4">
                    <div class="card user-card">
                        <div class="card-body">
                            <h5 class="user-name">
                                <?= !empty($staff_member['name']) ? htmlspecialchars($staff_member['name']) : 'Name not available' ?>
                            </h5>
                            <p class="user-email"><?= htmlspecialchars($staff_member['email']) ?></p>
                            <p><strong>Department:</strong> <?= htmlspecialchars($staff_member['department']) ?></p>
                            <p><strong>Position:</strong> <?= htmlspecialchars($staff_member['position']) ?></p>
                            <p><strong>Institute:</strong> <?= htmlspecialchars($staff_member['institute']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
