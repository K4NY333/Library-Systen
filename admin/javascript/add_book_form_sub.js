async function submitForm(event) {
    event.preventDefault(); 

    const formData = new FormData(document.getElementById("bookForm"));
    const response = await fetch("../php/add_book.php", {
        method: "POST",
        body: formData
    });

    const result = await response.text();

    if (response.ok) {
        alert("New book added successfully!"); 
        document.getElementById("bookForm").reset(); 
        document.getElementById("errorMessage").innerText = ""; 
    } else {
        document.getElementById("errorMessage").innerText = result; 
    }
}