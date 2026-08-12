<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$message = "";

$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings LIMIT 1"));

if (!$settings) {
    mysqli_query($conn, "INSERT INTO settings (company_name, system_name) VALUES ('Kipyegen Investment', 'Kipyegen ONE')");
    $settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings LIMIT 1"));
}

if (isset($_POST['save_settings'])) {
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $system_name = mysqli_real_escape_string($conn, $_POST['system_name']);
    $company_phone = mysqli_real_escape_string($conn, $_POST['company_phone']);
    $company_email = mysqli_real_escape_string($conn, $_POST['company_email']);
    $company_address = mysqli_real_escape_string($conn, $_POST['company_address']);
    $currency = mysqli_real_escape_string($conn, $_POST['currency']);
    $receipt_prefix = mysqli_real_escape_string($conn, $_POST['receipt_prefix']);
    $mpesa_shortcode = mysqli_real_escape_string($conn, $_POST['mpesa_shortcode']);
    $mpesa_consumer_key = mysqli_real_escape_string($conn, $_POST['mpesa_consumer_key']);
    $mpesa_consumer_secret = mysqli_real_escape_string($conn, $_POST['mpesa_consumer_secret']);

    $logo = $settings['logo'];

    if (!empty($_FILES['logo']['name'])) {
        $target_dir = "../../uploads/";

        $file_name = time() . "_" . basename($_FILES["logo"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
            $logo = "uploads/" . $file_name;
        }
    }

    $query = "UPDATE settings SET
        company_name='$company_name',
        system_name='$system_name',
        company_phone='$company_phone',
        company_email='$company_email',
        company_address='$company_address',
        currency='$currency',
        receipt_prefix='$receipt_prefix',
        mpesa_shortcode='$mpesa_shortcode',
        mpesa_consumer_key='$mpesa_consumer_key',
        mpesa_consumer_secret='$mpesa_consumer_secret',
        logo='$logo'
        WHERE id='".$settings['id']."'";

    if (mysqli_query($conn, $query)) {
        $message = "Settings updated successfully.";
        $settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings LIMIT 1"));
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
            <h4>System Settings</h4>
            <small>Manage company profile, receipts and M-Pesa settings</small>
        </div>
    </div>

    <div class="panel">
        <?php if ($message != "") { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Company Name</label>
                    <input type="text" name="company_name" class="form-control" value="<?php echo htmlspecialchars($settings['company_name']); ?>">
                </div>

                <div class="col-md-6">
                    <label>System Name</label>
                    <input type="text" name="system_name" class="form-control" value="<?php echo htmlspecialchars($settings['system_name']); ?>">
                </div>

                <div class="col-md-4">
                    <label>Company Phone</label>
                    <input type="text" name="company_phone" class="form-control" value="<?php echo htmlspecialchars($settings['company_phone']); ?>">
                </div>

                <div class="col-md-4">
                    <label>Company Email</label>
                    <input type="email" name="company_email" class="form-control" value="<?php echo htmlspecialchars($settings['company_email']); ?>">
                </div>

                <div class="col-md-4">
                    <label>Currency</label>
                    <input type="text" name="currency" class="form-control" value="<?php echo htmlspecialchars($settings['currency']); ?>">
                </div>

                <div class="col-md-12">
                    <label>Company Address</label>
                    <input type="text" name="company_address" class="form-control" value="<?php echo htmlspecialchars($settings['company_address']); ?>">
                </div>

                <div class="col-md-6">
                    <label>Receipt Prefix</label>
                    <input type="text" name="receipt_prefix" class="form-control" value="<?php echo htmlspecialchars($settings['receipt_prefix']); ?>">
                </div>

                <div class="col-md-6">
                    <label>Company Logo</label>
                    <input type="file" name="logo" class="form-control">
                </div>

                <?php if (!empty($settings['logo'])) { ?>
                    <div class="col-md-12">
                        <img src="/kipyegen_property_system/<?php echo $settings['logo']; ?>" width="120" style="border-radius:12px;">
                    </div>
                <?php } ?>

                <hr>

                <div class="col-md-4">
                    <label>M-Pesa Shortcode</label>
                    <input type="text" name="mpesa_shortcode" class="form-control" value="<?php echo htmlspecialchars($settings['mpesa_shortcode']); ?>">
                </div>

                <div class="col-md-4">
                    <label>M-Pesa Consumer Key</label>
                    <input type="text" name="mpesa_consumer_key" class="form-control" value="<?php echo htmlspecialchars($settings['mpesa_consumer_key']); ?>">
                </div>

                <div class="col-md-4">
                    <label>M-Pesa Consumer Secret</label>
                    <input type="password" name="mpesa_consumer_secret" class="form-control" value="<?php echo htmlspecialchars($settings['mpesa_consumer_secret']); ?>">
                </div>

                <div class="col-md-12">
                    <button type="submit" name="save_settings" class="quick-btn">Save Settings</button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>