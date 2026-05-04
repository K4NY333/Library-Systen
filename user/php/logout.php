<?php
session_start();
include 'the_connection_we_never_had.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE login_history SET logout_time = NOW() WHERE user_id = ? AND logout_time IS NULL");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("UPDATE user_activity SET active_status = FALSE WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

$_SESSION = [];
session_destroy();

echo "<script>
    if (window.top !== window.self) {
        window.top.location.href = '../../DashBoard.html';
    } else {
        window.location.href = '../../DashBoard.html';
    }
</script>";
exit();
?>
