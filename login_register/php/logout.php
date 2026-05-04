<?php
session_start();

// Include the database connection
include '../php/the_connection_we_never_had.php';

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Log logout time in login_history
    $stmt = $conn->prepare("UPDATE login_history SET logout_time = NOW() WHERE user_id = ? AND logout_time IS NULL");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    // Update user activity (set active status to false)
    $stmt = $conn->prepare("UPDATE user_activity SET active_status = FALSE WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
}

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to sign-in page
header("Location: ../../DashBoard.html");
exit();
?>
