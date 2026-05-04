<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/book_dsply_admin.css">
    <title>Books Dashboard</title>
</head>
<body>
    <main class="content">
        <button class="add-book-button" onclick="toggleAddBookForm()">Add New Book</button>

        <div class="book-grid">
            <?php
            include 'the_connection_we_never_had.php';

            $sql = "SELECT * FROM books";
            $result = $conn->query($sql);

            if ($result === false) {
                die("Error executing query: " . ($conn->error));
            }

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $imagePath = !empty($row['upload_image']) ? ($row['upload_image']) : 'path/to/default/image.jpg';

                    echo "<div class='book-card'>";
                    echo "<img src='" . $imagePath . "' alt='Book Cover' class='book-cover'>";
                    echo "<div class='overlay'>";
                    echo "<h3>" . ($row['book_title']) . "</h3>";
                    echo "<div class='description'>";
                    echo "<p><strong>Author:</strong> " . ($row['book_author']) . "</p>";
                    echo "<p><strong>Published:</strong> " . date('d/m/Y', strtotime($row['year_published'])) . "</p>";
                    echo "<p><strong>Category:</strong> " . ($row['book_category']) . "</p>";
                    echo "<p><strong>Description:</strong> " . ($row['book_description']) . "</p>";

                    echo "<form action='edit_book.php' method='GET'>";
                    echo "<input type='hidden' name='id' value='" . ($row['book_id']) . "'>";
                    echo "<button type='submit' class='button'>Edit Book</button>";
                    echo "</form>";

                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>No books found.</p>";
            }

            $conn->close();
            ?>
        </div>
    </main>
    <div id="addBookModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="toggleAddBookForm()">&times;</span>
            <?php include '../html/add_book.html';?>
        </div>
    </div>

    <script src="../javascript/add_book_dsply.js"></script>
</body>
</html>
