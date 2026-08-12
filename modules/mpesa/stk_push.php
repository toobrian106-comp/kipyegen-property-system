<?php
include "../../config/session.php";
include "../../config/auth.php";
include "../../config/db.php";

$message = "";

$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings LIMIT 1"));

$tenants = mysqli_query($conn, "
    SELECT tenants.id, tenants.full_name, tenants.tenant_code, tenants.phone, rooms.room_number
    FROM tenants
    LEFT JOIN rooms ON tenants.room_id = rooms.id
    WHERE tenants.status='Active'
    ORDER BY tenants.full_name ASC
");

function formatPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);

    if (substr($phone, 0, 1) == "0") {
        return "254" . substr($phone, 1);
    }

    if (substr($phone, 0, 3) == "254") {
        return $phone;
    }

    return $phone;
}

function getAccessToken($consumer_key, $consumer_secret) {
    $url = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";

    $credentials = base64_encode($consumer_key . ":" . $consumer_secret);

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ["Authorization: Basic " . $credentials]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($curl);
    curl_close($curl);

    $result = json_decode($response);

    return $result->access_token ?? null;
}

if (isset($_POST['send_stk'])) {
    $tenant_id = intval($_POST['tenant_id']);
    $phone = formatPhone($_POST['phone']);
    $amount = intval($_POST['amount']);
    $account_reference = mysqli_real_escape_string($conn, $_POST['account_reference']);
    $transaction_desc = mysqli_real_escape_string($conn, $_POST['transaction_desc']);

    $consumer_key = $settings['mpesa_consumer_key'];
    $consumer_secret = $settings['mpesa_consumer_secret'];
    $shortcode = $settings['mpesa_shortcode'];

    $passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";

    $timestamp = date("YmdHis");
    $password = base64_encode($shortcode . $passkey . $timestamp);

    $callback_url = "https://your-public-domain.com/kipyegen_property_system/modules/mpesa/callback.php";

    $access_token = getAccessToken($consumer_key, $consumer_secret);

    if (!$access_token) {
        $message = "Failed to generate M-Pesa access token. Check Consumer Key and Secret.";
    } else {
        $stk_url = "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest";

        $payload = [
            "BusinessShortCode" => $shortcode,
            "Password" => $password,
            "Timestamp" => $timestamp,
            "TransactionType" => "CustomerPayBillOnline",
            "Amount" => $amount,
            "PartyA" => $phone,
            "PartyB" => $shortcode,
            "PhoneNumber" => $phone,
            "CallBackURL" => $callback_url,
            "AccountReference" => $account_reference,
            "TransactionDesc" => $transaction_desc
        ];

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $stk_url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $access_token
        ]);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response, true);

        $merchant_request_id = $result['MerchantRequestID'] ?? "";
        $checkout_request_id = $result['CheckoutRequestID'] ?? "";
        $response_code = $result['ResponseCode'] ?? "";
        $response_description = $result['ResponseDescription'] ?? "";
        $customer_message = $result['CustomerMessage'] ?? "";

        mysqli_query($conn, "
            INSERT INTO mpesa_transactions
            (tenant_id, phone_number, amount, account_reference, transaction_desc, merchant_request_id, checkout_request_id, response_code, response_description, customer_message, status)
            VALUES
            ('$tenant_id', '$phone', '$amount', '$account_reference', '$transaction_desc', '$merchant_request_id', '$checkout_request_id', '$response_code', '$response_description', '$customer_message', 'Pending')
        ");

        if ($response_code == "0") {
            $message = "STK Push sent successfully. Ask the tenant to enter M-Pesa PIN.";
        } else {
            $message = "STK Push failed: " . $response_description;
        }
    }
}
?>

<?php include "../../includes/header.php"; ?>
<?php include "../../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="topbar">
        <div>
            <h4>M-Pesa STK Push</h4>
            <small>Send payment request directly to tenant phone</small>
        </div>

        <a href="transactions.php" class="quick-btn dark">Transactions</a>
    </div>

    <div class="panel">

        <?php if ($message != "") { ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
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
                                - Room <?php echo htmlspecialchars($t['room_number']); ?>
                                - <?php echo htmlspecialchars($t['phone']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="2547XXXXXXXX" required>
                </div>

                <div class="col-md-6">
                    <label>Amount</label>
                    <input type="number" name="amount" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Account Reference</label>
                    <input type="text" name="account_reference" class="form-control" placeholder="Room A1 Rent" required>
                </div>

                <div class="col-md-12">
                    <label>Description</label>
                    <input type="text" name="transaction_desc" class="form-control" value="Rent Payment">
                </div>

                <div class="col-md-12">
                    <button type="submit" name="send_stk" class="quick-btn">
                        Send STK Push
                    </button>
                </div>

            </div>
        </form>

    </div>

</div>

<?php include "../../includes/footer.php"; ?>