<?php
session_start();
include 'the_connection_we_never_had.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['book_id'], $data['user_id'], $data['rating'])) {
    $book_id = $data['book_id'];
    $user_id = $data['user_id'];
    $rating = $data['rating'];

    $rating_query = "INSERT INTO ratings (book_id, user_id, rating) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE rating = ?";
    $stmt = $conn->prepare($rating_query);
    $stmt->bind_param("iiii", $book_id, $user_id, $rating, $rating);
    $stmt->execute();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
}

?>