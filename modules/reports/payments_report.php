<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$month = $_GET['month'] ?? "";
$year = $_GET['year'] ?? date("Y");

$where = "WHERE payments.payment_year='$year'";

if ($month != "") {
    $safe_month = mysqli_real_escape_string($conn, $month);
    $where .= " AND payments.payment_month='$safe_month'";
}

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount),0) total FROM payments $where"))['total'];

$payments = mysqli_query($conn, "
SELECT payments.*, tenants.full_name, tenants.tenant_code, rooms.room_number
FROM payments
LEFT JOIN tenants ON payments.tenant_id = tenants.id
LEFT JOIN rooms ON tenants.room_id = rooms.id
$where
ORDER BY payments.payment_date DESC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Payments Report</h4>
            <small>Total collected: KSh <?php echo number_format($total, 2); ?></small>
        </div>
        <button onclick="window.print()" class="quick-btn dark">Print</button>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-5">
                    <select name="month" class="form-control">
                        <option value="">All Months</option>
                        <?php
                        $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                        foreach ($months as $m) {
                            $selected = ($month == $m) ? "selected" : "";
                            echo "<option $selected>$m</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <input type="number" name="year" class="form-control" value="<?php echo htmlspecialchars($year); ?>">
                </div>

                <div class="col-md-3">
                    <button class="quick-btn w-100">Filter</button>
                </div>
            </div>
        </form>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Room</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Code</th>
                    <th>Month</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($payments)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                        <td>KSh <?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                        <td><?php echo htmlspecialchars($row['transaction_code']); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_month']); ?> <?php echo htmlspecialchars($row['payment_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_date']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "../../includes/footer.php"; ?>