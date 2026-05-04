function searchBooks(event) {
    event.preventDefault(); 
    const searchTerm = document.getElementById('search').value.trim();

    if (searchTerm === "") {
        alert("Please enter a search term."); 
        return;
    }

    const iframe = document.getElementById('book-grid-frame'); 
    iframe.src = '../php/fetch_books.php?search=' + encodeURIComponent(searchTerm);
}
