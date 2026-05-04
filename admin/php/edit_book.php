<?php
include 'the_connection_we_never_had.php';

if (isset($_GET['id'])) {
    $bookId = ($_GET['id']);
    
    $sql = "SELECT * FROM books WHERE book_id = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error preparing statement: " . ($conn->error));
    }

    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc(); 
    } else {
        echo "No book found with the specified ID.";
        exit;
    }
} else {
    echo "No book ID specified.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form inputs
    $title = ($_POST['book_title']);
    $author = ($_POST['book_author']);
    $year = ($_POST['year_published']); 
    $category = ($_POST['book_category']);
    $description = ($_POST['book_description']);
    $link = ($_POST['book_link']);
    $image = ($_POST['upload_image']);

    $updateSql = "UPDATE books SET book_title = ?, book_author = ?, year_published = ?, book_category = ?, book_description = ?, book_link = ?, upload_image = ? WHERE book_id = ?";
    $updateStmt = $conn->prepare($updateSql);

    if ($updateStmt === false) {
        die("Error preparing update statement: " . ($conn->error));
    }

    $updateStmt->bind_param("ssissssi", $title, $author, $year, $category, $description, $link, $image, $bookId);

    if ($updateStmt->execute()) {
        echo "Book updated successfully.";
        header("Location: book_dsply.php"); 
        exit;
    } else {
        echo "Error updating book: " . ($conn->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/book_edit.css">
    <title>Edit Book</title>
</head>
<body>
    <h1>Edit Book</h1>
    <form method="POST">
        <label for="book_title">Title:</label>
        <input type="text" name="book_title" value="<?php echo ($book['book_title']); ?>" required>

        <label for="book_author">Author:</label>
        <input type="text" name="book_author" value="<?php echo ($book['book_author']); ?>" required>

        <label for="year_published">Year Published:</label>
        <input type="date" name="year_published" value="<?php echo ($book['year_published']); ?>" required>

        <label for="book_category">Category:</label>
        <input type="text" name="book_category" value="<?php echo ($book['book_category']); ?>" required>

        <label for="book_description">Description:</label>
        <textarea name="book_description" required><?php echo ($book['book_description']); ?></textarea>

        <label for="book_link">Link:</label>
        <input type="url" name="book_link" value="<?php echo ($book['book_link']); ?>" required>

        <label for="upload_image">Image:</label>
        <input type="text" name="upload_image" value="<?php echo ($book['upload_image']); ?>">

        <button type="submit">Update Book</button>
    </form>
</body>
</html>
