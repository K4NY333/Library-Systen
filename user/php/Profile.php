<?php
session_start();
include 'the_connection_we_never_had.php'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
        $stmt = $pdo->prepare("SELECT username, email, profile_picture FROM users WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['username'])) {
                $newUsername = trim($_POST['username']);
                if (!empty($newUsername)) {
                    $updateStmt = $pdo->prepare("UPDATE users SET username = :username WHERE user_id = :user_id");
                    $updateStmt->execute(['username' => $newUsername, 'user_id' => $userId]);
                    echo json_encode(['success' => true]);
                    exit;
                } else {
                    echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
                    exit;
                }
            }

            if (isset($_FILES['profile_picture'])) {
                $file = $_FILES['profile_picture'];
                $targetDir = "../images/";
                $targetFile = $targetDir . basename($file["name"]);

                $check = getimagesize($file["tmp_name"]);
                if($check === false) {
                    echo json_encode(['success' => false, 'message' => 'File is not an image.']);
                    exit;
                }

                if ($file["size"] > 1000000) {
                    echo json_encode(['success' => false, 'message' => 'File is too large.']);
                    exit;
                }

                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                if(!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
                    echo json_encode(['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF files are allowed.']);
                    exit;
                }

                if (move_uploaded_file($file["tmp_name"], $targetFile)) {
                    $updatePictureStmt = $pdo->prepare("UPDATE users SET profile_picture = :profile_picture WHERE user_id = :user_id");
                    $updatePictureStmt->execute(['profile_picture' => $targetFile, 'user_id' => $userId]);
                    echo json_encode(['success' => true, 'new_image' => $targetFile]);
                    exit;
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error uploading file.']);
                    exit;
                }
            }
        }
    } else {
        header("Location: ../../login_register/php/login.php");
        exit;
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="../css/profile.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#edit-button').click(function() {
            var editInput = $('#username-input');
            var usernameDisplay = $('#username-display');

            if (editInput.is(':visible')) {
                var newUsername = editInput.val();
                usernameDisplay.text(newUsername);

                $.ajax({
                    type: 'POST',
                    url: '',
                    data: { username: newUsername },
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.success) {
                            editInput.hide();
                            usernameDisplay.show();
                            $('#edit-button').text('Edit');
                        } else {
                            alert(result.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error occurred: ' + error);
                    }
                });
            } else {
                editInput.show().focus();
                usernameDisplay.hide();
                $(this).text('Save');
            }
        });

        $('#profile-picture').click(function() {
            $('#file-input').click();
        });

        $('#file-input').change(function() {
            var formData = new FormData();
            formData.append('profile_picture', this.files[0]);

            $.ajax({
                type: 'POST',
                url: '',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    var result = JSON.parse(response);
                    if (result.success) {
                        $('#profile-picture').attr('src', result.new_image);
                    } else {
                        alert(result.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error occurred: ' + error);
                }
            });
        });

        $('#settings-button').click(function() {
            $('#settings-dropdown').toggle();
        });

        $('#delete-account').click(function() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        $.ajax({
            url: '../php/delete_account.php',
            type: 'POST',
            dataType: 'json', 
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = '../../user/php/logout.php';
                } else {
                    alert(response.message || 'Error deleting account');
                }
            },
            error: function(xhr, status, error) {
                console.error('Delete account error:', {xhr, status, error});
                alert('Error deleting account. Please try again later.');
            }
        });
    }
});


        $('#signout').click(function() {
            $.ajax({
                url: 'logout.php',
                success: function() {
                    window.location.href = '../../user/php/logout.php';
                },
                error: function() {
                    alert('Error logging out.');
                }
            });
        });

        $('#change-password').click(function() {
            var email = prompt("Enter your email to confirm:");
            if (email) {
                var newPassword = prompt("Enter new password:");
                if (newPassword) {
                    $.ajax({
                        url: 'change_password.php',
                        type: 'POST',
                        data: { email: email, new_password: newPassword },
                        success: function(response) {
                            try {
                                var result = JSON.parse(response);
                                if (result && result.message) {
                                    alert(result.message);
                                } else {
                                    alert("Unexpected response from server.");
                                }
                            } catch (e) {
                                alert("Error parsing server response. Please try again later.");
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('Error changing password: ' + error);
                        }
                    });
                } else {
                    alert("Password change canceled.");
                }
            } else {
                alert("Email confirmation canceled.");
            }
        });
    });
    </script>
</head>
<body>
    <main>
        <div class="profile-container">
            <div class="profile-header">
                <img id="profile-picture" src="<?php echo ($user['profile_picture']); ?>" alt="Add Photo" class="profile-picture">
                <input type="file" id="file-input" accept="image/*">
                <h2>
                    <span id="username-display"><?php echo ($user['username']); ?></span>
                    <input type="text" id="username-input" class="edit-input" name="username" value="<?php echo ($user['username']); ?>" required>
                    <button id="edit-button">Edit</button>
                </h2>
                <div class="settings">
                    <div id="settings-dropdown" class="settings-dropdown">
                        <a href="#" id="change-password">Change Password</a>
                        <a href="#" id="delete-account">Delete Account</a>
                    </div>
                </div>
            </div>
        </div>
        <button id="settings-button">Settings</button>
        <button id="signout">Sign Out</button>
    </main>
</body>
</html>
