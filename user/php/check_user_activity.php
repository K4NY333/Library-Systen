<?php

include_once 'the_connection_we_never_had.php'; 

function isUserActive($conn, $userId) {
    if (!$userId) {
        return false;
    }

    $stmt = $conn->prepare("SELECT active_status FROM user_activity WHERE user_id = ?");
    if ($stmt === false) {
        error_log("Database error: " . $conn->error); // Log any errors
        return false;
    }

    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['active_status'] == 1; 
    } else {
        error_log("No user activity found for user_id: " . $userId);
    }

    return false; 
}
