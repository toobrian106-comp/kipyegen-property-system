<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$type = $_GET['type'] ?? 'payments';
?>

<!DOCTYPE html>
<html>
<head>
    <title>PDF Report</title>
    <style>
        body { font-family: Arial; padding: 30px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { border: 1px solid #333; padding: 8px; font-size: 13px; }
        th { background: #eee; }
        .print-btn { margin-bottom: 20px; padding: 10px 15px; }
    </style>
</head>
<body>

<button onclick="window.print()" class="print-btn">Print / Save as PDF</button>

<h2>Kipyegen Investment <?php echo ucfirst($type); ?> Report</h2>

<table>
<?php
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
            <td>KSh ".number_format($row['amount'],2)."</td>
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
            <td>KSh ".number_format($row['monthly_rent'],2)."</td>
            <td>KSh ".number_format($row['deposit'],2)."</td>
            <td>{$row['status']}</td>
        </tr>";
    }
}
?>
</table>

</body>
</html>