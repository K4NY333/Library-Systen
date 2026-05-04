<?php
session_start();
include 'the_connection_we_never_had.php';

if (isset($_POST['email']) && isset($_POST['new_password'])) {
    $email = trim($_POST['email']);
    $newPassword = password_hash(trim($_POST['new_password']), PASSWORD_BCRYPT);

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Verify email exists for the user
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email AND user_id = :user_id");
        $stmt->execute(['email' => $email, 'user_id' => $_SESSION['user_id']]);
        if ($stmt->rowCount() === 1) {
            // Update the password
            $updateStmt = $pdo->prepare("UPDATE users SET password = :password WHERE user_id = :user_id");
            $updateStmt->execute(['password' => $newPassword, 'user_id' => $_SESSION['user_id']]);
            echo json_encode(['success' => true, 'message' => 'Password changed successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Email confirmation failed.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error changing password.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
}
?>
