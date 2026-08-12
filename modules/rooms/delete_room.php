<?php
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT room_photo FROM rooms WHERE id='$id'"));

    if ($room && !empty($room['room_photo'])) {
        $photo_path = "../../" . $room['room_photo'];
        if (file_exists($photo_path)) {
            unlink($photo_path);
        }
    }

    if (!isset($conn) || !$conn) {
        // DB connection missing, stop and redirect
        header("Location: manage_rooms.php");
        exit();
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM rooms WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: manage_rooms.php");
exit();
?>