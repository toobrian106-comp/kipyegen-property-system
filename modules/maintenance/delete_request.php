<?php
include __DIR__ . "/../../config/session.php";
include __DIR__ . "/../../config/auth.php";
include __DIR__ . "/../../config/db.php";

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $request = mysqli_fetch_assoc(mysqli_query($conn, "SELECT request_photo FROM maintenance_requests WHERE id='$id'"));

    if ($request && !empty($request['request_photo'])) {
        $photo_path = "../../" . $request['request_photo'];
        if (file_exists($photo_path)) {
            unlink($photo_path);
        }
    }

    mysqli_query($conn, "DELETE FROM maintenance_requests WHERE id='$id'");
}

header("Location: manage_requests.php");
exit();
