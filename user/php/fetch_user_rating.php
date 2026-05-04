<?php
session_start();
include 'the_connection_we_never_had.php';

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id']) || !isset($_GET['book_id'])) {
    echo json_encode(['error' => 'User not logged in or book ID not provided.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = intval($_GET['book_id']);

$query = "SELECT rating FROM ratings WHERE user_id = ? AND book_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(['success' => true, 'rating' => intval($row['rating'])]);
} else {
    echo json_encode(['success' => true, 'rating' => 0]); // No rating found, return 0
}
?>
