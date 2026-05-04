<?php
function getBooksByCategory($conn, $category) {
    $stmt = $conn->prepare("SELECT * FROM books WHERE book_category = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    return $stmt->get_result();
}

function getAllBooks($conn) {
    $stmt = $conn->prepare("SELECT * FROM books");
    $stmt->execute();
    return $stmt->get_result();
}

?>