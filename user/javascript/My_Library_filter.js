$(document).ready(function () {
    // Function to load books based on the selected status
    function loadBooks(status) {
        $.ajax({
            type: 'POST',
            url: '../php/My_Library.php',
            data: { status: status },
            success: function (response) {
                $('#book-list').html(response);
                // Reattach the click event listener for the remove buttons after loading new content
                attachRemoveBookEvent();
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', status, error);
                // Optional: Display an error message to the user
                showNotification('An error occurred while loading books', 'error');
            }
        });
    }

    // Initial load of all books
    loadBooks('');

    // Event listener for navigation links to filter books by status
    $('.library-nav a').on('click', function (e) {
        e.preventDefault(); // Prevent the default anchor click behavior
        var status = $(this).data('status'); // Get the status from the data attribute
        loadBooks(status); // Call the loadBooks function with the selected status
    });

    // Function to attach event listeners for remove book buttons
    function attachRemoveBookEvent() {
        $('.remove-book-button').off('click').on('click', function () {
            const bookId = $(this).data('book-id');
            if (confirm('Are you sure you want to remove this book from your library?')) {
                removeBook(bookId);
            }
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

        fetch('../php/My_Library.php', {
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
                const bookElement = $('#book-' + bookId);
                if (bookElement.length) {
                    bookElement.remove(); // Remove the book from the UI
                }
                showNotification(data.message, 'success'); // Show success notification
            } else {
                showNotification(data.message || 'Error removing book', 'error'); // Show error notification
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred while removing the book', 'error');
        });
    }

    // Function to display notifications
    function showNotification(message, type) {
        const notification = $('<div></div>')
            .addClass('notification ' + type)
            .text(message)
            .appendTo('body');

        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
});
