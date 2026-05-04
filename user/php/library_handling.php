<?php
session_start();
include_once 'the_connection_we_never_had.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'updateStatus' && isset($_POST['book_id']) && isset($_POST['status'])) {
    
    $book_id = intval($_POST['book_id']);
    $status = htmlspecialchars($_POST['status']);
    $user_id = $_SESSION['user_id']; 

    try {
        $stmt = $conn->prepare("SELECT * FROM library_status WHERE user_id = ? AND book_id = ?");
        $stmt->bind_param("ii", $user_id, $book_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE library_status SET status = ? WHERE user_id = ? AND book_id = ?");
            $stmt->bind_param("sii", $status, $user_id, $book_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO library_status (user_id, book_id, status) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $user_id, $book_id, $status);
        }

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Status updated successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to update status."]);
        }

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "An error occurred: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request parameters."]);
}
?>
