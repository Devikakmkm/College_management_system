<?php
session_start();
include '../db.php'; // Database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 500px;
            margin-top: 50px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        h2 {
            color: #1877f2;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
        .form-control {
            margin-bottom: 20px;
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #dddfe2;
        }
        .form-control:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px rgba(24, 119, 242, 0.2);
        }
        .btn-primary {
            background-color: #1877f2;
            border: none;
            width: 100%;
            padding: 12px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #166fe5;
        }
        .alert {
            margin-top: 20px;
            border-radius: 8px;
        }
        .message-container {
            margin-bottom: 30px;
            text-align: center;
        }
        .message-container p {
            font-size: 20px;
            color: #28a745;
            font-weight: bold;
        }
        .options-container {
            display:flex;
            justify-content: space-between;
            margin-top: 5px;
        }
        .options-container .btn {
            width: 85%;
        }
        .form-group {
            position: relative;
        }
        .form-group i {
            position: absolute;
            top: 14px;
            left: 10px;
            color: #90949c;
        }
        .form-group input {
            padding-left: 35px;
        }
        .password-toggle {
            position: absolute;
            top: 14px;
            right: 10px;
            color: #90949c;
            cursor: pointer;
        }
        .form-text {
            font-size: 12px;
            color: #65676b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user-plus me-2"></i>User Registration</h2>

        <?php
        // Collect form data if it's the first submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['existing'])) {
            $role = $_POST['role']; // 'staff' or 'student'
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            // Determine the table based on role
            $table = ($role === 'staff') ? 'stafflogin' : 'studentlogin';

            // Input validation
            if (empty($name) || empty($email) || empty($password)) {
                echo '<div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-triangle me-2"></i>All fields are required.</div>';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo '<div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-triangle me-2"></i>Invalid email format.</div>';
            } elseif (strlen($password) < 8) {
                echo '<div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-triangle me-2"></i>Password must be at least 8 characters long.</div>';
            } else {
                // Check if the email already exists
                $sql = "SELECT * FROM $table WHERE email = ?";
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        // Email exists
                        $row = $result->fetch_assoc();

                        // Check password
                        if (password_verify($password, $row['password'])) {
                            // Store user info in session for later use
                            $_SESSION['user_email'] = $email;
                            $_SESSION['user_name'] = $row['name'];
                            $_SESSION['role'] = $role;
                            $_SESSION['user_id'] = $row['id'];

                            // Prompt the user if they want to log in as the existing user
                            echo "<div class='message-container'>
                                    <p><i class='fas fa-user-check me-2'></i>User with the same email already exists: <strong>{$row['name']}</strong></p>
                                  </div>";
                            echo "<div class='options-container'>
                                    <form method='POST' action=''>
                                      <button class='btn btn-primary' name='existing' value='yes'><i class='fas fa-sign-in-alt me-2'></i>Log in as {$row['name']}</button>
                                    </form>
                                    <form method='POST' action=''>
                                      <button class='btn btn-primary' name='existing' value='no'><i class='fas fa-user-edit me-2'></i>Enter New Details</button>
                                    </form>
                                  </div>";
                            exit();  // Stop further execution until a choice is made
                        } else {
                            // Password mismatch
                            echo '<div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-triangle me-2"></i>Incorrect password. Please try again.</div>';
                        }
                    } else {
                        // New user: Store details in the database
                        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                        $sql = "INSERT INTO $table (name, email, password) VALUES (?, ?, ?)";
                        if ($stmt = $conn->prepare($sql)) {
                            $stmt->bind_param("sss", $name, $email, $hashed_password);

                            if ($stmt->execute()) {
                                // Successful registration, log in the user
                                $_SESSION['user_id'] = $conn->insert_id;
                                $_SESSION['user_name'] = $name;
                                $_SESSION['role'] = $role;
                                echo "<div class='message-container'>
                                        <p><i class='fas fa-check-circle me-2'></i>Registration and login successful! Welcome, <strong>{$name}</strong></p>
                                      </div>";
                                echo "<script>setTimeout(function() { window.location.href = '../../index.php'; }, 3000);</script>";
                                exit();
                            } else {
                                echo '<div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-triangle me-2"></i>Error: Could not register user. ' . $stmt->error . '</div>';
                            }
                        }
                    }

                    $stmt->close();  // Close the prepared statement
                } else {
                    echo '<div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-triangle me-2"></i>Error preparing statement: ' . $conn->error . '</div>';
                }
            }
        } elseif (isset($_POST['existing'])) {
            // If the user clicked "yes" to log in with existing details
            if ($_POST['existing'] === 'yes') {
                // Log in as the existing user using session data
                echo "<script>window.location.href = '../../index.php';</script>";
                exit();
            } elseif ($_POST['existing'] === 'no') {
                // User declined to log in with existing details
                // Display the form to enter unique details
                echo "<div class='message-container'>
                        <p><i class='fas fa-info-circle me-2'></i>Please enter unique details to register.</p>
                      </div>";
            }
        }

        // If no data is submitted yet or user chose to enter new details, show the form
        if (!isset($_POST['existing']) || $_POST['existing'] === 'no') {
            ?>
            <form method="POST" action="">
                <div class="form-group">
                    <select name="role" class="form-control" required aria-label="Select Role">
                        <option value="">Select Role</option>
                        <option value="staff">Staff</option>
                        <option value="student">Student</option>
                    </select>
                </div>
                <div class="form-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Name" required class="form-control" aria-label="Name">
                </div>
                <div class="form-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" required class="form-control" aria-label="Email">
                </div>
                <div class="form-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Password" required class="form-control" aria-label="Password">
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    <small id="passwordHelp" class="form-text">Password must be at least 8 characters long.</small>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus me-2"></i>Register</button>
            </form>
            <?php
        }

        $conn->close();  // Close the database connection at the end
        ?>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
