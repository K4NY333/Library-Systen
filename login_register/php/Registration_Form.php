<?php
session_start();
include 'the_connection_we_never_had.php'; // Include your database connection file

$message = ''; // Initialize message variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the posted values
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);

    // Check if passwords match
    if ($password !== $confirmPassword) {
        $message = 'Error: Passwords do not match.';
    } else {
        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Prepare an SQL statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, status) VALUES (?, ?, ?, ?)");
        $status = 'user'; // Set user status to 'user'

        // Bind parameters
        $stmt->bind_param("ssss", $username, $email, $hashedPassword, $status);

        // Execute the statement
        if ($stmt->execute()) {
            $message = 'Registration successful! You can now log in.';
        } else {
            $message = 'Error: ' . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    }
}

// Close the database connection
$conn->close();

// Redirect back to the registration page with a message
header("Location: ../html/Sign_In.html?message=" . urlencode($message));
exit;
?>
