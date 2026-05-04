<?php
include 'the_connection_we_never_had.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'addComment') {
        if (isset($_SESSION['user_id']) && !empty($_POST['comment_text'])) {
            $book_id = intval($_POST['book_id']);
            $comment_text = mysqli_real_escape_string($conn, $_POST['comment_text']);
            $user_id = $_SESSION['user_id'];
            $query = "INSERT INTO comments (book_id, comment_text, user_id, comment_date) VALUES (?, ?, ?, NOW())";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isi", $book_id, $comment_text, $user_id);

            if ($stmt->execute()) {
                $new_comment_id = $stmt->insert_id; // Get the last inserted comment ID
                echo json_encode(['success' => true, 'comment_id' => $new_comment_id]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add comment.']);
            }            
            $stmt->close();
        }
    } elseif ($action === 'editComment') {
        if (isset($_POST['comment_id'], $_POST['comment_text'])) {
            $comment_id = intval($_POST['comment_id']);
            $comment_text = mysqli_real_escape_string($conn, $_POST['comment_text']);
            $query = "UPDATE comments SET comment_text = ? WHERE comment_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $comment_text, $comment_id);

            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to edit comment.']);
            }
            $stmt->close();
        }
    } elseif ($action === 'deleteComment') {
        if (isset($_POST['comment_id'])) {
            $comment_id = intval($_POST['comment_id']);
            $query = "DELETE FROM comments WHERE comment_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $comment_id);

            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete comment.']);
            }
            $stmt->close();
        }
    }
}
?>
