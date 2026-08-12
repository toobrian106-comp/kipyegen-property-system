<?php
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/db.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $lease = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM leases WHERE id='$id'"));

    if ($lease) {
        $tenant_id = $lease['tenant_id'];
        $room_id = $lease['room_id'];

        mysqli_query($conn, "UPDATE leases SET status='Terminated' WHERE id='$id'");
        mysqli_query($conn, "UPDATE tenants SET status='Moved Out' WHERE id='$tenant_id'");
        mysqli_query($conn, "UPDATE rooms SET status='Vacant' WHERE id='$room_id'");
    }
}

header("Location: manage_leases.php");
exit();
