<?php
session_start();
include_once 'the_connection_we_never_had.php'; // Ensure you include your database connection

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login_register/php/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// AJAX handler for book deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_book_id'])) {
    header('Content-Type: application/json');
    
    // Validate input
    $book_id = filter_var($_POST['delete_book_id'], FILTER_VALIDATE_INT);
    if ($book_id === false) {
        echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
        exit();
    }
    
    try {
        // Prepare DELETE statement
        $sql = "DELETE FROM library_status WHERE user_id = ? AND book_id = ?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception('Error preparing query: ' . $conn->error);
        }
        
        $stmt->bind_param('ii', $user_id, $book_id);
        
        if (!$stmt->execute()) {
            throw new Exception('Error executing query: ' . $stmt->error);
        }
        
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Book removed successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Book not found in your library']);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        error_log($e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while removing the book']);
    }
    
    exit();
}

// Regular page load - display books
$status_filter = isset($_POST['status']) ? $_POST['status'] : '';

$sql = "
    SELECT b.*, ls.status 
    FROM books b
    INNER JOIN library_status ls ON b.book_id = ls.book_id
    WHERE ls.user_id = ?
";

if (!empty($status_filter)) {
    $sql .= " AND ls.status = ?";
}

$stmt = $conn->prepare($sql);

if ($stmt) {
    if (!empty($status_filter)) {
        $stmt->bind_param('is', $user_id, $status_filter);
    } else {
        $stmt->bind_param('i', $user_id);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $output = '';

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $output .= "<div class='library-book-card' id='book-" . htmlspecialchars($row['book_id']) . "'>";
            $output .= "<a href='../php/book_page.php?book_id=" . htmlspecialchars($row['book_id']) . "'>"; 
            $output .= "<img src='" . htmlspecialchars($row['upload_image']) . "' alt='Book Image' class='library-book-cover'>";
            $output .= "</a>";
            $output .= "<div class='library-overlay'>";
            $output .= "<p class='library-status'>Status: " . htmlspecialchars($row['status']) . "</p>";
            $output .= "<button class='remove-book-button' data-book-id='" . htmlspecialchars($row['book_id']) . "'>Remove from Library</button>";
            $output .= "</div>";
            $output .= "</div>";
        }
    } else {
        $output .= "<p>No books found</p>";
    }

    echo $output;
    $stmt->close();
} else {
    die("Prepare failed: " . $conn->error);
}

$conn->close();
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load books based on the current status filter
    function loadBooks(status) {
        const formData = new FormData();
        formData.append('status', status);

        fetch(window.location.href, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(data => {
            document.getElementById('book-list').innerHTML = data;
            attachRemoveBookEvent(); // Reattach event listeners for the new content
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred while loading books', 'error');
        });
    }

    // Initial load of all books
    loadBooks(''); // Load all books initially

    // Event delegation for status filter buttons
    document.querySelectorAll('.library-nav a').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const status = this.getAttribute('data-status'); // Use data attribute for status
            loadBooks(status); // Load books based on the selected status
        });
    });

    // Function to attach event listeners for remove book buttons
    function attachRemoveBookEvent() {
        document.querySelectorAll('.remove-book-button').forEach(function(button) {
            button.addEventListener('click', function() {
                const bookId = this.getAttribute('data-book-id');
                if (confirm('Are you sure you want to remove this book from your library?')) {
                    removeBook(bookId);
                }
            });
        });
    }

    // Function to remove a book
    function removeBook(bookId) {
        if (!bookId) {
            console.error('Invalid book ID');
            return;
        }

        const formData = new FormData();
        formData.append('delete_book_id', bookId);

        fetch(window.location.href, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const bookElement = document.getElementById('book-' + bookId);
                if (bookElement) {
                    bookElement.remove();
                }
                showNotification(data.message, 'success');
            } else {
                showNotification(data.message || 'Error removing book', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred while removing the book', 'error');
        });
    }

    // Function to show notifications
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        document.body.appendChild(notification);

        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
});
</script>

<style>
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    border-radius: 4px;
    color: white;
    z-index: 1000;
    animation: slideIn 0.3s ease-out;
}

.notification.success {
    background-color: #4CAF50;
}

.notification.error {
    background-color: #f44336;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.remove-book-button {
    background-color: #ff4d4d;
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.remove-book-button:hover {
    background-color: #ff3333;
}
</style>
