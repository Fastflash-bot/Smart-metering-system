<?php
// DB connection
include 'config.php';

// Get M-Pesa callback JSON
$callbackJSON = file_get_contents('php://input');
file_put_contents('mpesa_callback.json', $callbackJSON); // Log for debugging

$data = json_decode($callbackJSON, true);

$resultCode = $data['Body']['stkCallback']['ResultCode'] ?? null;
$resultDesc = $data['Body']['stkCallback']['ResultDesc'] ?? '';
$metadata = $data['Body']['stkCallback']['CallbackMetadata']['Item'] ?? [];

// Only process if transaction is successful
if ($resultCode == 0) {
    $amount = 0;
    $receipt = '';
    $phone = '';
    $transTime = '';

    foreach ($metadata as $item) {
        if ($item['Name'] === 'Amount') $amount = $item['Value'];
        if ($item['Name'] === 'MpesaReceiptNumber') $receipt = $item['Value'];
        if ($item['Name'] === 'PhoneNumber') $phone = $item['Value'];
        if ($item['Name'] === 'TransactionDate') $transTime = $item['Value'];
    }

    // Normalize phone to match 2547xxxxxxxx format
    $normalized_phone = preg_replace('/[^0-9]/', '', $phone);

    // ✅ Step 1: Match user by phone number
    $stmt = $conn->prepare("SELECT id FROM users WHERE phone = ?");
    $stmt->bind_param("s", $normalized_phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        $user_id = $user['id'];

        // ✅ Step 2: Save the payment
        $stmt = $conn->prepare("INSERT INTO payments (user_id, amount, payment_date) VALUES (?, ?, NOW())");
        $stmt->bind_param("id", $user_id, $amount);
        $stmt->execute();

        // ✅ Step 3: Calculate and insert tokens (100 Ksh = 5.0 tokens → 0.05/token per Ksh)
        $tokens = $amount * 0.05;
        $stmt = $conn->prepare("INSERT INTO tokens (user_id, units_purchased, units) VALUES (?, ?, ?)");
        $stmt->bind_param("idd", $user_id, $amount, $tokens);
        $stmt->execute();

        // ✅ Step 4: Log success
        $log_message = "SUCCESS: User ID $user_id paid Ksh $amount - Receipt: $receipt\n";
        file_put_contents('success_log.txt', $log_message, FILE_APPEND);
    } else {
        // 🚨 No matching user found
        $log_message = "ERROR: No user found with phone: $normalized_phone\n";
        file_put_contents('error_log.txt', $log_message, FILE_APPEND);
    }
} else {
    // ❌ Failed STK Push
    $log_message = "FAILED: STK Push failed - $resultDesc\n";
    file_put_contents('failure_log.txt', $log_message, FILE_APPEND);
}
?>
