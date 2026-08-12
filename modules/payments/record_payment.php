<?php
include "../../config/session.php";
include "../../config/auth.php";
require_once "../../config/db.php";
/** @var mysqli $conn */

$message = "";

$tenants = mysqli_query($conn, "
    SELECT tenants.id, tenants.full_name, tenants.tenant_code, rooms.room_number
    FROM tenants
    LEFT JOIN rooms ON tenants.room_id = rooms.id
    WHERE tenants.status='Active'
    ORDER BY tenants.full_name ASC
");

if (isset($_POST['save_payment'])) {
    $tenant_id = intval($_POST['tenant_id']);
    $amount = floatval($_POST['amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $transaction_code = mysqli_real_escape_string($conn, $_POST['transaction_code']);
    $payment_month = mysqli_real_escape_string($conn, $_POST['payment_month']);
    $payment_year = intval($_POST['payment_year']);
    $payment_date = $_POST['payment_date'];
    $recorded_by = $_SESSION['user_id'];

    $lease_id = !empty($_POST['lease_id']) ? intval($_POST['lease_id']) : "NULL";

    $payment_query = "
        INSERT INTO payments
        (tenant_id, lease_id, amount, payment_method, transaction_code, payment_month, payment_year, payment_date, recorded_by)
        VALUES
        ('$tenant_id', $lease_id, '$amount', '$payment_method', '$transaction_code', '$payment_month', '$payment_year', '$payment_date', '$recorded_by')
    ";

    if (mysqli_query($conn, $payment_query)) {

        $payment_id = mysqli_insert_id($conn);
        $receipt_number = "REC-" . date("Y") . "-" . str_pad($payment_id, 6, "0", STR_PAD_LEFT);

        $receipt_query = "
            INSERT INTO receipts
            (receipt_number, payment_id, tenant_id, amount, payment_method, transaction_code, generated_by)
            VALUES
            ('$receipt_number', '$payment_id', '$tenant_id', '$amount', '$payment_method', '$transaction_code', '$recorded_by')
        ";

        if (mysqli_query($conn, $receipt_query)) {
            $receipt_id = mysqli_insert_id($conn);
            header("Location: ../receipts/view_receipt.php?id=" . $receipt_id);
            exit();
        } else {
            $message = "Payment saved, but receipt was not created: " . mysqli_error($conn);
        }

    } else {
        $message = "Payment error: " . mysqli_error($conn);
    }
}
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>Record Rent Payment</h4>
            <small>Add tenant rent payment and generate receipt automatically</small>
        </div>

        <a href="manage_payments.php" class="quick-btn dark">Manage Payments</a>
    </div>

    <div class="panel">

        <?php if ($message != "") { ?>
            <div class="alert alert-danger">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Tenant</label>
                    <select name="tenant_id" class="form-control" required>
                        <option value="">Select Tenant</option>

                        <?php while ($t = mysqli_fetch_assoc($tenants)) { ?>
                            <option value="<?php echo $t['id']; ?>">
                                <?php echo htmlspecialchars($t['full_name']); ?>
                                (<?php echo htmlspecialchars($t['tenant_code']); ?>)
                                - Room <?php echo htmlspecialchars($t['room_number']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Lease ID</label>
                    <input type="number" name="lease_id" class="form-control" placeholder="Leave empty if not linked to lease">
                </div>

                <div class="col-md-6">
                    <label>Amount Paid</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Payment Method</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="Cash">Cash</option>
                        <option value="M-Pesa">M-Pesa</option>
                        <option value="Bank">Bank</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Transaction Code</label>
                    <input type="text" name="transaction_code" class="form-control" placeholder="M-Pesa / Bank / Cash reference">
                </div>

                <div class="col-md-3">
                    <label>Payment Month</label>
                    <select name="payment_month" class="form-control" required>
                        <?php
                        $months = [
                            'January','February','March','April','May','June',
                            'July','August','September','October','November','December'
                        ];

                        foreach ($months as $month) {
                            $selected = ($month == date('F')) ? "selected" : "";
                            echo "<option value='$month' $selected>$month</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Payment Year</label>
                    <input type="number" name="payment_year" value="<?php echo date('Y'); ?>" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" class="form-control" required>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="save_payment" class="quick-btn">
                        Save Payment & Generate Receipt
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>