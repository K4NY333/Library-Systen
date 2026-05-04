document.getElementById('myLibraryBtn').addEventListener('click', function(event) {
    event.preventDefault(); 

    fetch('../html/My_Library.html') 
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            document.getElementById('myLibraryContent').innerHTML = html; 
            document.getElementById('myLibraryContent').style.display = 'block';
            document.querySelector('.sidebar').style.display = 'none'; 
            document.querySelector('.content').style.display = 'none'; 
            
            // After content is loaded, initialize the library functionality
            initializeLibrary();
        })
        .catch(error => {
            console.error('Error loading My Library:', error);
        });
});

// Initialize library functionality
function initializeLibrary() {
    // First load books
    loadBooks('');

    // Add event listener for filter clicks
    document.querySelectorAll('.library-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const status = this.getAttribute('status');
            loadBooks(status);
        });
    });

 
}



function loadBooks(status) {
    fetch('../php/My_Library.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `status=${encodeURIComponent(status || '')}`
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('book-list').innerHTML = html;
    })
    .catch(error => {
        console.error('Error loading books:', error);
    });
}

function removeBook(bookId) {
    const formData = new FormData();
    formData.append('delete_book_id', bookId);

    fetch('../php/My_Library.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const bookElement = document.getElementById('book-' + bookId);
            if (bookElement) {
                bookElement.remove();
                alert(data.message);
            }
        } else {
            alert(data.message || 'Error removing book');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while removing the book');
    });
}