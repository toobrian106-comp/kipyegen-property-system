<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

// Ensure $conn is defined (fallback for missing/incorrect include path)
if (!isset($conn) || !$conn) {
    // Adjust these defaults if your environment differs
    $db_host = '127.0.0.1';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'kipyegen_property_system';
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    if (!$conn) {
        die('Database connection error: ' . mysqli_connect_error());
    }
}

$id = intval($_GET['id'] ?? 0);

$payment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM payments WHERE id='$id'"));

if (!$payment) {
    header("Location: manage_payments.php");
    exit();
}

$tenants = mysqli_query($conn, "
    SELECT tenants.id, tenants.full_name, tenants.tenant_code, rooms.room_number
    FROM tenants
    LEFT JOIN rooms ON tenants.room_id = rooms.id
    WHERE tenants.status='Active'
    ORDER BY tenants.full_name ASC
");

$message = "";

if (isset($_POST['update_payment'])) {
    $tenant_id = intval($_POST['tenant_id']);
    $lease_id = intval($_POST['lease_id']);
    $amount = floatval($_POST['amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $transaction_code = mysqli_real_escape_string($conn, $_POST['transaction_code']);
    $payment_month = mysqli_real_escape_string($conn, $_POST['payment_month']);
    $payment_year = intval($_POST['payment_year']);
    $payment_date = $_POST['payment_date'];

    $query = "UPDATE payments SET
        tenant_id='$tenant_id',
        lease_id='$lease_id',
        amount='$amount',
        payment_method='$payment_method',
        transaction_code='$transaction_code',
        payment_month='$payment_month',
        payment_year='$payment_year',
        payment_date='$payment_date'
        WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: manage_payments.php");
        exit();
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="topbar">
        <div>
            <h4>Edit Payment</h4>
            <small>Update rent payment record</small>
        </div>
        <a href="manage_payments.php" class="quick-btn dark">Back</a>
    </div>

    <div class="panel">
        <?php if ($message != "") { ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Tenant</label>
                    <select name="tenant_id" class="form-control" required>
                        <?php while ($t = mysqli_fetch_assoc($tenants)) { ?>
                            <option value="<?php echo $t['id']; ?>" <?php if ($t['id'] == $payment['tenant_id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($t['full_name']); ?> 
                                (<?php echo htmlspecialchars($t['tenant_code']); ?>) - Room <?php echo htmlspecialchars($t['room_number']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Lease ID</label>
                    <input type="number" name="lease_id" class="form-control" value="<?php echo htmlspecialchars($payment['lease_id']); ?>">
                </div>

                <div class="col-md-6">
                    <label>Amount Paid</label>
                    <input type="number" step="0.01" name="amount" class="form-control" value="<?php echo htmlspecialchars($payment['amount']); ?>" required>
                </div>

                <div class="col-md-6">
                    <label>Payment Method</label>
                    <select name="payment_method" class="form-control" required>
                        <?php foreach (['Cash','M-Pesa','Bank'] as $method) { ?>
                            <option value="<?php echo $method; ?>" <?php if ($payment['payment_method'] == $method) echo "selected"; ?>>
                                <?php echo $method; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Transaction Code</label>
                    <input type="text" name="transaction_code" class="form-control" value="<?php echo htmlspecialchars($payment['transaction_code']); ?>">
                </div>

                <div class="col-md-3">
                    <label>Payment Month</label>
                    <select name="payment_month" class="form-control" required>
                        <?php 
                        $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                        foreach ($months as $month) { ?>
                            <option value="<?php echo $month; ?>" <?php if ($payment['payment_month'] == $month) echo "selected"; ?>>
                                <?php echo $month; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Payment Year</label>
                    <input type="number" name="payment_year" value="<?php echo htmlspecialchars($payment['payment_year']); ?>" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date" value="<?php echo htmlspecialchars($payment['payment_date']); ?>" class="form-control" required>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="update_payment" class="quick-btn">
                        Update Payment
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>