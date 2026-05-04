<?php
include 'the_connection_we_never_had.php';
session_start();

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'addRating':
            // Ensure the user is logged in
            if (!isset($_SESSION['user_id'])) {
                echo json_encode(['success' => false, 'message' => 'You must be logged in to rate a book.']);
                exit();
            }

            // Validate input
            $book_id = intval($_POST['book_id']);
            $rating = intval($_POST['rating']);
            $user_id = $_SESSION['user_id'];

            // Validate rating value
            if ($rating < 1 || $rating > 5) {
                echo json_encode(['success' => false, 'message' => 'Invalid rating value.']);
                exit();
            }

            // Check if the user has already rated this book
            $check_query = "SELECT * FROM ratings WHERE book_id = ? AND user_id = ?";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bind_param("ii", $book_id, $user_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                // Update existing rating
                $update_query = "UPDATE ratings SET rating = ? WHERE book_id = ? AND user_id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("iii", $rating, $book_id, $user_id);
                $update_stmt->execute();
            } else {
                // Insert new rating
                $insert_query = "INSERT INTO ratings (book_id, user_id, rating) VALUES (?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->bind_param("iii", $book_id, $user_id, $rating);
                $insert_stmt->execute();
            }

            echo json_encode(['success' => true]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>
