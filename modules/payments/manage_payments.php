<?php
include __DIR__ . "/../../config/session.php";
include __DIR__ . "/../../config/auth.php";
include __DIR__ . "/../../config/db.php";

$search = $_GET['search'] ?? "";
$safe_search = mysqli_real_escape_string($conn, $search);

$payments = mysqli_query($conn, "
    SELECT payments.*, tenants.full_name, tenants.tenant_code, rooms.room_number, users.full_name AS recorded_by_name
    FROM payments
    LEFT JOIN tenants ON payments.tenant_id = tenants.id
    LEFT JOIN rooms ON tenants.room_id = rooms.id
    LEFT JOIN users ON payments.recorded_by = users.id
    WHERE tenants.full_name LIKE '%$safe_search%'
    OR tenants.tenant_code LIKE '%$safe_search%'
    OR rooms.room_number LIKE '%$safe_search%'
    OR payments.transaction_code LIKE '%$safe_search%'
    OR payments.payment_method LIKE '%$safe_search%'
    ORDER BY payments.id DESC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>Rent Payments</h4>
            <small>View, search and manage rent payments</small>
        </div>
        <a href="record_payment.php" class="quick-btn">Record Payment</a>
    </div>

    <div class="panel">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search tenant, room, transaction code or payment method"
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <button class="quick-btn w-100">Search</button>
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
                    <th>Recorded By</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (mysqli_num_rows($payments) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($payments)) { ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($row['full_name']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['tenant_code']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                        <td>KSh <?php echo number_format($row['amount'], 2); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $row['payment_method'] == 'M-Pesa' ? 'success' : ($row['payment_method'] == 'Bank' ? 'primary' : 'dark'); ?>">
                                <?php echo htmlspecialchars($row['payment_method']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($row['transaction_code']); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_month']); ?> <?php echo htmlspecialchars($row['payment_year']); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['recorded_by_name']); ?></td>
                        <td>
                            <a href="edit_payment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete_payment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this payment?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="9" class="text-center">No payment records found.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>