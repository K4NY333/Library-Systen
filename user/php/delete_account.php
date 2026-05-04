<?php
session_start();
include 'the_connection_we_never_had.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No user session found.']);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Delete related records first (based on your database structure)
        // Delete from login_history
        $stmt = $pdo->prepare("DELETE FROM login_history WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        
        // Delete from user_activity
        $stmt = $pdo->prepare("DELETE FROM user_activity WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        
        // Delete from comments
        $stmt = $pdo->prepare("DELETE FROM comments WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        
        // Delete from ratings
        $stmt = $pdo->prepare("DELETE FROM ratings WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        
        // Delete from library_status
        $stmt = $pdo->prepare("DELETE FROM library_status WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        
        // Finally, delete the user
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        
        // If we got here, commit the transaction
        $pdo->commit();
        
        // Clear the session
        session_unset();
        session_destroy();
        
        echo json_encode([
            'success' => true,
            'message' => 'Account deleted successfully.'
        ]);
        
    } catch (Exception $e) {
        // Something went wrong, rollback the transaction
        $pdo->rollBack();
        throw $e;
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>