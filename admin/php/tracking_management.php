<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Data Display</title>
    <link rel="stylesheet" href="../css/tracking_management.css"> <!-- Link to the new CSS file -->
</head>
<body>

    <div class="content">
        <?php
        include 'the_connection_we_never_had.php';

        // Function to display table data with book title and username
        function displayTableData($conn, $tableName) {
            if ($tableName == 'comments') {
                $sql = "SELECT comments.comment_text, books.book_title, users.username
                        FROM comments
                        JOIN books ON comments.book_id = books.book_id
                        JOIN users ON comments.user_id = users.user_id";
            } elseif ($tableName == 'ratings') {
                $sql = "SELECT ratings.rating, books.book_title, users.username
                        FROM ratings
                        JOIN books ON ratings.book_id = books.book_id
                        JOIN users ON ratings.user_id = users.user_id";
            } elseif ($tableName == 'library_status') {
                $sql = "SELECT library_status.status, books.book_title, users.username
                        FROM library_status
                        JOIN books ON library_status.book_id = books.book_id
                        JOIN users ON library_status.user_id = users.user_id";
            }

            // Check if the query executes successfully
            $result = $conn->query($sql);

            if (!$result) {
                // If query fails, output the error
                echo "Error: " . $conn->error . "<br>";
                return;
            }

            if ($result->num_rows > 0) {
                echo "<h2>" . ucfirst($tableName) . "</h2>";
                echo "<table><thead><tr>";

                // Fetch the column names
                if ($tableName == 'comments') {
                    echo "<th>Comment</th><th>Book Title</th><th>Username</th>";
                } elseif ($tableName == 'ratings') {
                    echo "<th>Rating</th><th>Book Title</th><th>Username</th>";
                } elseif ($tableName == 'library_status') {
                    echo "<th>Status</th><th>Book Title</th><th>Username</th>";
                }
                
                echo "</tr></thead><tbody>";

                // Fetch the rows
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $cell) {
                        echo "<td>" . htmlspecialchars($cell) . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</tbody></table><br>";
            } else {
                echo "<p>No records found in " . htmlspecialchars($tableName) . ".</p><br>";
            }
        }

        // Array of table names to display
        $tableNames = ['comments', 'ratings', 'library_status'];

        // Loop through each table and display its data
        foreach ($tableNames as $tableName) {
            displayTableData($conn, $tableName);
        }

        // Close the connection
        $conn->close();
        ?>
    </div>

</body>
</html>
