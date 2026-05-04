function loadCategory(genre) {
    console.log(`Loading books for genre: ${genre}`); 
    const iframe = document.getElementById('book-grid-frame'); 
    iframe.src = `../php/fetch_books.php?genre=${encodeURIComponent(genre)}`; 
    document.getElementById('sidebar').classList.remove('hidden'); 
    closeProfile(); d
}
