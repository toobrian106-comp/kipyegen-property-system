<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$id = intval($_GET['id'] ?? 0);

if ($id > 0 && isset($conn) && $conn) {
    $stmt = mysqli_prepare($conn, "DELETE FROM payments WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: manage_payments.php");
exit();