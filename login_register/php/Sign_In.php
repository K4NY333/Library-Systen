<?php
session_start();

include '../php/the_connection_we_never_had.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = null;

        // Check if the email belongs to an admin
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            
            if (password_verify($password, $admin['password'])) {
                $_SESSION['email'] = $admin['email'];
                $_SESSION['status'] = $admin['status'];
                $_SESSION['admin_id'] = $admin['admin_id'];  // Storing admin_id

                // Insert or update admin's activity in admin_activity table
                $admin_id = $admin['admin_id'];
                $stmt = $conn->prepare("INSERT INTO admin_activity (admin_id, login_time, last_active, active_status) 
                VALUES (?, NOW(), NOW(), TRUE)
                ON DUPLICATE KEY UPDATE last_active = NOW(), active_status = TRUE");
                $stmt->bind_param("i", $admin_id);
                $stmt->execute();

                // Redirect to admin dashboard
                header("Location: ../../admin/html/Admin.html");
                exit();
            } else {
                header("Location: ../html/Sign_In.html?error=Invalid credentials.");
                exit();
            }
        } else {
            // Check if the email belongs to a user
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['status'] = $user['status'];
                    $_SESSION['user_id'] = $user['user_id'];  // Store user_id

                    // Set user as active in user_activity table
                    $user_id = $user['user_id'];
                    $stmt = $conn->prepare("INSERT INTO user_activity (user_id, login_time, last_active, active_status) 
                    VALUES (?, NOW(), NOW(), TRUE)
                    ON DUPLICATE KEY UPDATE last_active = NOW(), active_status = TRUE");
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();

                    // Redirect to user dashboard
                    header("Location: ../../user/html/DashBoard_user.html");
                    exit();
                } else {
                    header("Location: ../html/Sign_In.html?error=Invalid credentials.");
                    exit();
                }
            } else {
                header("Location: ../html/Sign_In.html?error=User not found.");
                exit();
            }
        }

        if ($stmt) {
            $stmt->close();
        }

    } else {
        header("Location: ../html/Sign_In.html?error=Please fill in all fields.");
        exit();
    }
}

$conn->close();
?>


<!-- Session Start: Starts a session to track logged-in users.
Database Connection: Connects to the database (the_connection_we_never_had.php).
Form Submission Check: If the login form is submitted via POST, the script proceeds.
Sanitize Input: The email input is sanitized to prevent malicious input.
Admin Check:
It first checks if the email exists in the admins table.
If found, it verifies the password.
If the password is correct, the user is logged in as an admin and redirected to the admin dashboard.
User Check:
If not found in the admins table, it checks the users table for the email.
If the user exists and the password is correct, they are logged in as a regular user and redirected to their dashboard.
Error Handling:
If the email or password is incorrect, or if the user is not found, an error message is displayed.
Empty Input Handling: If either the email or password field is empty, an error is displayed.
Connection Close: The database connection is closed after processing. -->