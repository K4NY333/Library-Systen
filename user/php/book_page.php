<?php
include 'the_connection_we_never_had.php';
session_start();

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['book_id']) || empty($_GET['book_id'])) {
    echo "Error: No book selected.";
    exit();
}

$book_id = intval($_GET['book_id']);
$user_id = $_SESSION['user_id']; // Assuming user ID is stored in session

// Fetch book details
$query = "SELECT book_title, book_author, year_published, book_category, book_description, book_link, upload_image FROM books WHERE book_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $book = $result->fetch_assoc();
    $category = $book['book_category'];
} else {
    echo "Error: Book not found.";
    exit();
}

// Fetch similar books
$similar_books_query = "SELECT book_id, book_title, upload_image FROM books WHERE book_category = ? AND book_id != ? LIMIT 5";
$similar_books_stmt = $conn->prepare($similar_books_query);
$similar_books_stmt->bind_param("si", $category, $book_id);
$similar_books_stmt->execute();
$similar_books_result = $similar_books_stmt->get_result();

// Fetch comments
$comment_query = "SELECT comments.comment_id, comments.comment_text, comments.comment_date, users.username, comments.user_id 
                  FROM comments JOIN users ON comments.user_id = users.user_id 
                  WHERE comments.book_id = ? ORDER BY comment_date DESC";
$comment_stmt = $conn->prepare($comment_query);
$comment_stmt->bind_param("i", $book_id);
$comment_stmt->execute();
$comments_result = $comment_stmt->get_result();

// Fetch saved status from library_status table
$status = "Progress"; // Default status if none exists in the database
$library_status_query = "SELECT status FROM library_status WHERE user_id = ? AND book_id = ?";
$library_status_stmt = $conn->prepare($library_status_query);
$library_status_stmt->bind_param("ii", $user_id, $book_id);
$library_status_stmt->execute();
$library_status_stmt->bind_result($dbStatus);
if ($library_status_stmt->fetch() && $dbStatus) {
    $status = $dbStatus;
}
$library_status_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($book['book_title']); ?> - Book Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/book_page.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
<div class="book-container">
    <div class="book-header">
        <div class="book-cover">
            <img src="<?php echo '../uploads/' . ($book['upload_image']); ?>" alt="Book Cover">
        </div>

        <div class="book-info">
            <h1><?php echo ($book['book_title']); ?></h1>
            <p><strong>Author:</strong> <?php echo ($book['book_author']); ?></p>
            <p><strong>Year Published:</strong> <?php echo ($book['year_published']); ?></p>
            <p><strong>Category:</strong> <?php echo ($book['book_category']); ?></p>
            <a class="read-btn" href="<?php echo ($book['book_link']); ?>" onclick="readBook('<?php echo ($book['book_link']); ?>'); return false;">READ</a>

            <button id="addToLibraryBtn" class="library-btn">Add to Library</button>
                <div id="libraryOptions" class="library-options" style="display: none;">
                    <button class="library-option" data-status="Finished">Finished</button>
                    <button class="library-option" data-status="Reading">Reading</button>
                    <button class="library-option" data-status="Dropped">Dropped</button>
                    <button class="library-option" data-status="Favorite">Favorite</button>
                    <button class="library-option" data-status="To Read">To Read</button>
                </div>
                <div id="selectedStatus">Progress: </div>

            <div id="ratingSection">
                <h2>Rate this Book</h2>
                <div class="star-rating">
                <span data-value="1" style="cursor: pointer;">&#9733;</span>
                    <span data-value="2" style="cursor: pointer;">&#9733;</span>
                    <span data-value="3" style="cursor: pointer;">&#9733;</span>
                    <span data-value="4" style="cursor: pointer;">&#9733;</span>
                    <span data-value="5" style="cursor: pointer;">&#9733;</span>
            </div>
                <button id="submitRatingBtn">Submit Rating</button>
                <p id="ratingMessage" style="display: none;"></p>
            </div>

        </div>
    </div>
    <p class="book-description"><?php echo ($book['book_description']); ?></p>

    <script>
    $(document).ready(function () {
        let selectedRating = <?php echo isset($currentRating) ? $currentRating : 0; ?>;

        function updateStarColors() {
            $(".star-rating span").each(function() {
                $(this).css("color", $(this).data("value") <= selectedRating ? "gold" : "lightgray");
            });
        }
 // Fetch the user's rating for the book
 $.get("fetch_user_rating.php", { book_id: <?php echo $book_id; ?> }, function(response) {
        const result = JSON.parse(response);
        if (result.success) {
            selectedRating = result.rating; // Set the selected rating to the fetched rating
            updateStarColors(); // Update star colors based on the fetched rating
        } else {
            console.error("Error fetching rating:", result.error);
        }
    });


        // Event listener for star click
        $(".star-rating span").on("click", function () {
            selectedRating = $(this).data("value");
            updateStarColors(); // Update star colors when clicked
        });

        // Event listener for rating submission
        $("#submitRatingBtn").on("click", function () {
            if (selectedRating === 0) {
                alert("Please select a rating before submitting.");
                return;
            }

            $.post("rating_handling.php", 
            { 
                action: "addRating", 
                book_id: <?php echo $book_id; ?>, 
                rating: selectedRating 
            }, 
            function(response) {
                console.log("Server response:", response); // Debugging output
                try {
                    const result = JSON.parse(response);
                    if (result.success) {
                        $("#ratingMessage").text("Thank you for your rating!").show();
                        updateStarColors();
                    } else {
                        alert(result.message || "Failed to submit rating.");
                    }
                } catch (error) {
                    console.error("Error parsing response:", error);
                    alert("An error occurred while submitting your rating.");
                }
            }).fail(function() {
                alert("Failed to submit rating. Please try again.");
            });
        });
    });
</script>


<script>
// Library options toggle
$("#addToLibraryBtn").on("click", function () {
    $("#libraryOptions").toggle();
});

$(document).ready(function() {
    // Set initial status from PHP variable
    const savedStatus = "<?php echo $status; ?>";
    $("#selectedStatus").text("Progress: " + savedStatus);
});

$(".library-option").on("click", function () {
    const status = $(this).data("status");
    $("#selectedStatus").text("Progress: " + status);

    // Update status in the database via AJAX
    $.post("library_handling.php", {
        action: "updateStatus",
        book_id: <?php echo $book_id; ?>,
        status: status
    }, function(response) {
        console.log(response);

        const result = JSON.parse(response);

        if (result.success) {
            let message = "";
            switch (status) {
                case "Finished":
                    message = "The book has been marked as Finished.";
                    break;
                case "Reading":
                    message = "Enjoy your current reading!";
                    break;
                case "Dropped":
                    message = "The book has been marked as Dropped.";
                    break;
                case "Favorite":
                    message = "Added to your Favorites!";
                    break;
                case "To Read":
                    message = "Added to your To Read list.";
                    break;
            }
            alert(message);
        } else {
            alert(result.message || "An error occurred.");
        }

        $("#libraryOptions").hide();
    }).fail(function() {
        alert("Failed to update status. Please try again.");
    });
});
</script>
    <!-- Similar Books Section based on  -->
    <div class="similar-books-section">
        <h2>Suggested</h2>
        <div class="similar-books-container">
            <?php if ($similar_books_result && $similar_books_result->num_rows > 0): ?>
                <?php while ($similar_book = $similar_books_result->fetch_assoc()): ?>
                    <div class="similar-book-item">
                        <img src="<?php echo '../uploads/' . ($similar_book['upload_image']); ?>" alt="<?php echo ($similar_book['book_title']); ?>">
                        <a href="book_page.php?book_id=<?php echo $similar_book['book_id']; ?>" class="read-btn">View</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No similar books found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="comment-section">
        <h2>Comments</h2>
        <?php if (isset($_SESSION['user_id'])): ?>
            <form id="addCommentForm">
                <textarea name="comment_text" id="comment_text" placeholder="Write your comment here..." required></textarea>
                <button type="submit">Post Comment</button>
            </form>
        <?php else: ?>
            <p>You must <a href="../../login_register/php/Sign_In.php">log in</a> to comment.</p>
        <?php endif; ?>
        <div id="commentsList" class="comments-list">
            <?php if ($comments_result && $comments_result->num_rows > 0): ?>
                <?php while ($comment = $comments_result->fetch_assoc()): ?>
                    <div class="comment-item" data-comment-id="<?php echo $comment['comment_id']; ?>">
                        <p><strong><?php echo ($comment['username']); ?></strong> on <?php echo date("F j, Y, g:i a", strtotime($comment['comment_date'])); ?></p>
                        <p><?php echo ($comment['comment_text']); ?></p>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] === $comment['user_id']): ?>
                            <a href="#" class="edit-comment" data-comment-id="<?php echo $comment['comment_id']; ?>">Edit</a>
                            <a href="#" class="delete-comment" data-comment-id="<?php echo $comment['comment_id']; ?>">Delete</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div id="commentsList" class="comments-list">
                    <p class="no-comments">No comments yet. Be the first to comment!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

<script>
   // Handle comment submission
    $("#addCommentForm").on("submit", function(e) {
        e.preventDefault(); // Prevent default form submission
        const commentText = $("#comment_text").val();

        $.post("comment_handling.php", { action: "addComment", book_id: <?php echo $book_id; ?>, comment_text: commentText }, function(response) {
            const result = JSON.parse(response);
            if (result.success) {
                // Check if there was a 'no comments yet' message and remove it if present
                const noCommentsMessage = $("#commentsList").find(".no-comments");
                if (noCommentsMessage.length) {
                    noCommentsMessage.remove(); // Remove the no comments message
                }
                
                // Add the new comment
                $("#commentsList").prepend(`
                    <div class="comment-item" data-comment-id="${result.comment_id}">
                        <p><strong>You</strong> just now</p>
                        <p>${commentText}</p>
                        <a href="#" class="edit-comment" data-comment-id="${result.comment_id}">Edit</a>
                        <a href="#" class="delete-comment" data-comment-id="${result.comment_id}">Delete</a>
                    </div>
                `);
                $("#comment_text").val(""); 
            } else {
                alert(result.message || "Failed to post comment.");
            }
        }).fail(function() {
            alert("Failed to post comment. Please try again.");
        });
    });

        // Handle edit comment
        $(document).on("click", ".edit-comment", function(e) {
        e.preventDefault(); 
        const commentId = $(this).data("comment-id");
        const commentItem = $(this).closest(".comment-item");
        const commentText = commentItem.find("p:nth-child(2)").text(); 

        commentItem.html(`
            <textarea class="edit-comment-text">${commentText}</textarea>
            <button class="save-comment" data-comment-id="${commentId}">Save</button>
            <button class="cancel-edit">Cancel</button>
        `);

        // Handle save comment
        $(".save-comment").on("click", function() {
            const newText = $(this).siblings(".edit-comment-text").val();
            const commentId = $(this).data("comment-id");
            
            $.post("comment_handling.php", {action: "editComment", comment_id: commentId, comment_text: newText}, function(response) {
                commentItem.html(`
                    <p><strong>You</strong> just now</p>
                    <p>${newText}</p>
                    <a href="#" class="edit-comment" data-comment-id="${commentId}">Edit</a>
                    <a href="#" class="delete-comment" data-comment-id="${commentId}">Delete</a>
                `);
            }).fail(function() {
                alert("Failed to edit comment. Please try again.");
            });
        });

        // Handle cancel edit
        $(document).on("click", ".cancel-edit", function() {
            commentItem.html(`
                <p><strong>${commentItem.find("strong").text()}</strong></p>
                <p>${commentText}</p>
                <a href="#" class="edit-comment" data-comment-id="${commentId}">Edit</a>
                <a href="#" class="delete-comment" data-comment-id="${commentId}">Delete</a>
            `   );
            });
        });

        // Handle delete comment
        $(document).on("click", ".delete-comment", function(e) {
            e.preventDefault();
            const commentId = $(this).data("comment-id");

            if (confirm("Are you sure you want to delete this comment?")) {
                $.post("comment_handling.php", {action: "deleteComment", comment_id: commentId}, function(response) {
                    $(`.comment-item[data-comment-id="${commentId}"]`).remove();
                }).fail(function() {
                    alert("Failed to delete comment. Please try again.");
                });
            }
        });
    </script>
</div>
</body>
</html>
