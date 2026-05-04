<?php
session_start();
include 'the_connection_we_never_had.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "You are not logged in."]);
    exit;
}

$user_id = $_SESSION['user_id'];

$response = ["success" => true, "message" => ""];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = '../images/';
        $fileName = uniqid() . '-' . basename($_FILES['profile_image']['name']);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFilePath)) {
            $sql = "UPDATE users SET profile_image = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $targetFilePath, $user_id);
            if ($stmt->execute()) {
                $response["message"] = "Profile image updated successfully.";
            } else {
                $response["success"] = false;
                $response["message"] = "Error updating profile image in the database.";
            }
            $stmt->close();
        } else {
            $response["success"] = false;
            $response["message"] = "Error moving the uploaded file.";
        }
    } else {
        $response["success"] = false;
        $response["message"] = "No file uploaded or there was an upload error.";
    }

    // Update bio if provided
    if (!empty($_POST['bio'])) {
        $bio = $_POST['bio'];
        $sql = "UPDATE users SET bio = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $bio, $user_id);
        if ($stmt->execute()) {
            $response["message"] .= " Bio updated successfully.";
        } else {
            $response["success"] = false;
            $response["message"] .= " Error updating bio in the database.";
        }
        $stmt->close();
    }
}

$conn->close();
echo json_encode($response);
?>
