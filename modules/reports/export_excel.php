<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$type = $_GET['type'] ?? 'payments';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename={$type}_report.xls");

echo "<table border='1'>";

if ($type == "payments") {
    echo "<tr><th>Tenant</th><th>Amount</th><th>Method</th><th>Month</th><th>Date</th></tr>";

    $data = mysqli_query($conn, "
    SELECT payments.*, tenants.full_name
    FROM payments
    LEFT JOIN tenants ON payments.tenant_id = tenants.id
    ORDER BY payments.id DESC
    ");

    while ($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
            <td>{$row['full_name']}</td>
            <td>{$row['amount']}</td>
            <td>{$row['payment_method']}</td>
            <td>{$row['payment_month']} {$row['payment_year']}</td>
            <td>{$row['payment_date']}</td>
        </tr>";
    }
}

if ($type == "rooms") {
    echo "<tr><th>Room</th><th>Rent</th><th>Deposit</th><th>Status</th></tr>";

    $data = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number ASC");

    while ($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
            <td>{$row['room_number']}</td>
            <td>{$row['monthly_rent']}</td>
            <td>{$row['deposit']}</td>
            <td>{$row['status']}</td>
        </tr>";
    }
}

echo "</table>";
exit();
?>