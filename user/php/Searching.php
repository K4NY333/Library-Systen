<?php
function searchBooks($conn, $searchTerm) {
    $stmt = $conn->prepare("
        SELECT * FROM books 
        WHERE book_title LIKE ? 
        OR book_author LIKE ? 
        OR year_published LIKE ? 
        OR book_description LIKE ?
    ");
    
    $searchWildcard = "%" . $searchTerm . "%";
    $stmt->bind_param("ssss", $searchWildcard, $searchWildcard, $searchWildcard, $searchWildcard);
    $stmt->execute();
    return $stmt->get_result();
}

?>