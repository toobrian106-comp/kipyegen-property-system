<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$id = intval($_GET['id'] ?? 0);

if ($id > 0 && $id != $_SESSION['user_id']) {
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
}

header("Location: manage_users.php");
exit();
?>