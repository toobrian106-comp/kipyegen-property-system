<?php
$id = intval($_GET['id'] ?? 0);

header("Location: print_receipt.php?id=" . $id);
exit();
?>