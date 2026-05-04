function toggleAddBookForm() {
    var modal = document.getElementById('addBookModal');
    if (modal.style.display === "none" || modal.style.display === "") {
        modal.style.display = "flex";
    } else {
        modal.style.display = "none";
    }
}

window.onclick = function(event) {
    var modal = document.getElementById('addBookModal');
    if (event.target === modal) {
        modal.style.display = "none";
    }
}