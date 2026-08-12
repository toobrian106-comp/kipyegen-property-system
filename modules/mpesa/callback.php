<?php
include "../../config/db.php";

$data = file_get_contents("php://input");

file_put_contents("mpesa_callback_log.txt", $data . PHP_EOL, FILE_APPEND);

$response = json_decode($data, true);

$callback = $response['Body']['stkCallback'] ?? null;

if ($callback) {
    $merchant_request_id = $callback['MerchantRequestID'] ?? "";
    $checkout_request_id = $callback['CheckoutRequestID'] ?? "";
    $result_code = $callback['ResultCode'] ?? "";
    $result_description = $callback['ResultDesc'] ?? "";

    $mpesa_receipt_number = "";
    $amount = 0;
    $phone = "";

    if (isset($callback['CallbackMetadata']['Item'])) {
        foreach ($callback['CallbackMetadata']['Item'] as $item) {
            if ($item['Name'] == "Amount") {
                $amount = $item['Value'];
            }

            if ($item['Name'] == "MpesaReceiptNumber") {
                $mpesa_receipt_number = $item['Value'];
            }

            if ($item['Name'] == "PhoneNumber") {
                $phone = $item['Value'];
            }
        }
    }

    $status = ($result_code == 0) ? "Successful" : "Failed";

    mysqli_query($conn, "
        UPDATE mpesa_transactions SET
        result_code='$result_code',
        result_description='$result_description',
        mpesa_receipt_number='$mpesa_receipt_number',
        phone='$phone',
        amount='$amount',
        status='$status'
        WHERE checkout_request_id='$checkout_request_id'
    ");

    if ($result_code == 0) {
        $txn = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mpesa_transactions WHERE checkout_request_id='$checkout_request_id'"));

        if ($txn) {
            $tenant_id = $txn['tenant_id'];
            $recorded_by = 1;
            $month = date("F");
            $year = date("Y");
            $date = date("Y-m-d");

            mysqli_query($conn, "
                INSERT INTO payments
                (tenant_id, amount, payment_method, transaction_code, payment_month, payment_year, payment_date, recorded_by)
                VALUES
                ('$tenant_id', '$amount', 'M-Pesa', '$mpesa_receipt_number', '$month', '$year', '$date', '$recorded_by')
            ");

            $payment_id = mysqli_insert_id($conn);
            $receipt_number = "REC-" . date("Y") . "-" . str_pad($payment_id, 6, "0", STR_PAD_LEFT);

            mysqli_query($conn, "
                INSERT INTO receipts
                (receipt_number, payment_id, tenant_id, amount, payment_method, transaction_code, generated_by)
                VALUES
                ('$receipt_number', '$payment_id', '$tenant_id', '$amount', 'M-Pesa', '$mpesa_receipt_number', '$recorded_by')
            ");
        }
    }
}

echo json_encode([
    "ResultCode" => 0,
    "ResultDesc" => "Callback received successfully"
]);
?>