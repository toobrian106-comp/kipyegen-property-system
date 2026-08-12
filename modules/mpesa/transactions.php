<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$search = $_GET['search'] ?? "";
$safe_search = mysqli_real_escape_string($conn, $search);

$transactions = mysqli_query($conn, "
    SELECT mpesa_transactions.*, tenants.full_name, tenants.tenant_code
    FROM mpesa_transactions
    LEFT JOIN tenants ON mpesa_transactions.tenant_id = tenants.id
    WHERE tenants.full_name LIKE '%$safe_search%'
    OR tenants.tenant_code LIKE '%$safe_search%'
    OR mpesa_transactions.phone_number LIKE '%$safe_search%'
    OR mpesa_transactions.mpesa_receipt_number LIKE '%$safe_search%'
    OR mpesa_transactions.checkout_request_id LIKE '%$safe_search%'
    ORDER BY mpesa_transactions.id DESC
");
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>M-Pesa Transactions</h4>
            <small>Track STK push requests and payment confirmations</small>
        </div>

        <a href="stk_push.php" class="quick-btn">New STK Push</a>
    </div>

    <div class="panel">

        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search tenant, phone, receipt or checkout ID"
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
                    <th>Phone</th>
                    <th>Amount</th>
                    <th>Receipt</th>
                    <th>Checkout ID</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($transactions) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($transactions)) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($row['full_name']); ?><br>
                                <small><?php echo htmlspecialchars($row['tenant_code']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                            <td>KSh <?php echo number_format($row['amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['mpesa_receipt_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['checkout_request_id']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $row['status'] == 'Successful' ? 'success' : ($row['status'] == 'Failed' ? 'danger' : 'warning'); ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($row['result_description']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="8" class="text-center">No M-Pesa transactions found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>