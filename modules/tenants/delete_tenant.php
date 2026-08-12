<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

// Ensure $conn is available. If config didn't set it, try to create a fallback connection
if (empty($conn)) {
    if (defined('DB_HOST') && defined('DB_USER') && defined('DB_PASS') && defined('DB_NAME')) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    } else {
        // cannot proceed without a DB connection
        header("Location: manage_tenants.php");
        exit();
    }
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $tenant = mysqli_fetch_assoc(mysqli_query($conn, "SELECT room_id, photo FROM tenants WHERE id='$id'"));

    if ($tenant) {
        if (!empty($tenant['photo'])) {
            $photo_path = "../../" . $tenant['photo'];
            if (file_exists($photo_path)) unlink($photo_path);
        }

        if (!empty($tenant['room_id'])) {
            $room_id = intval($tenant['room_id']);
            mysqli_query($conn, "UPDATE rooms SET status='Vacant' WHERE id='$room_id'");
        }

        mysqli_query($conn, "DELETE FROM tenants WHERE id='$id'");
    }
}

header("Location: manage_tenants.php");
exit();
