<?php

include 'the_connection_we_never_had.php';

$stmt = $conn->prepare("INSERT INTO books (book_title, book_author, year_published, book_category, book_description, book_link, upload_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $book_title, $book_author, $year_published, $book_category, $book_description, $book_link, $upload_image);

$book_title = $_POST['tittle'];
$book_author = $_POST['author'];
$year_published = $_POST['yrPublished'];
$book_category = $_POST['bkCategory'];
$book_description = $_POST['description'];
$book_link = $_POST['link'];

if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
    $imageTmpPath = $_FILES['image']['tmp_name'];
    $imageName = $_FILES['image']['name'];
    $imageSize = $_FILES['image']['size'];
    $imageType = $_FILES['image']['type'];
    
    $targetDir = "../images/";
    $upload_image = $targetDir . basename($imageName);
    
    if (move_uploaded_file($imageTmpPath, $upload_image)) {
        if ($stmt->execute()) {
            echo "New book added successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error uploading the image.";
    }
} else {
    echo "Error with file upload.";
}
$stmt->close();
$conn->close();
?>
