<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/fetch_books.css">
    <title>Books Dashboard</title>
</head>
<body>
    <main>
        <div class="book-grid">
            <?php
            session_start();

            // Including necessary files
            include_once 'the_connection_we_never_had.php';
            include_once 'book_sorting.php';
            include_once 'Searching.php';
            include_once 'check_user_activity.php'; 

            // Function to get the average rating and total ratings for a book
            function getBookRatings($conn, $bookId) {
                $query = "SELECT AVG(rating) AS average_rating, COUNT(rating) AS total_ratings FROM ratings WHERE book_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $bookId);
                $stmt->execute();
                $result = $stmt->get_result();
                return $result->fetch_assoc();
            }

            // Check if the user is logged in
            $isUserLoggedIn = isset($_SESSION['user_id']);
            $userId = $isUserLoggedIn ? $_SESSION['user_id'] : null;
            $isActiveUser = false;

            if ($isUserLoggedIn) {
                $isActiveUser = isUserActive($conn, $userId);
            }

            if (isset($_GET['category'])) {
                $category = $_GET['category'];
                $result = getBooksByCategory($conn, $category);
            } elseif (isset($_GET['search'])) {
                $searchTerm = $_GET['search'];
                $result = searchBooks($conn, $searchTerm);
            } else {
                $result = getAllBooks($conn);
            }

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Fetch ratings for the current book
                    $ratings = getBookRatings($conn, $row['book_id']);
                    $averageRating = isset($ratings['average_rating']) ? round($ratings['average_rating'], 1) : 0;
                    $totalRatings = isset($ratings['total_ratings']) ? $ratings['total_ratings'] : 0;

                    if ($isUserLoggedIn) {
                        echo "<a href='../php/book_page.php?book_id=" . $row['book_id'] . "' class='book-link'>";
                    }

                    echo "<div class='book-card'>";
                    echo "<img src='" . ($row['upload_image']) . "' alt='Book Cover' class='book-cover'>";
                    echo "<div class='overlay'>";
                    echo "<h3>" . "</h3>";
                    echo "<div class='description'>";
                    echo "<p><strong>Average Rating:</strong> " . ($averageRating > 0 ? $averageRating : "No ratings yet");
                    echo "<p><strong>Number of Rater's:</strong> " . $totalRatings ; // Display ratings info
                    echo "</div>";

                    if (!$isUserLoggedIn) {
                        echo "<p class='inactive-message'>Log in to access this book.</p>";
                    }

                    echo "</div>"; // Close overlay
                    echo "</div>"; // Close book card

                    if ($isUserLoggedIn) {
                        echo "</a>"; // Close book link
                    }
                }
            } else {
                echo "<p>No books found.</p>";
            }

            $conn->close();
            ?>
        </div>
    </main>
</body>
</html>
