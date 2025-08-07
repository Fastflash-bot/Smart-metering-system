<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php'; // Reuse header for styling consistency
include 'access_token.php';
include 'config.php';

$amount = intval(str_replace(',', '', $_POST['amount']));

// Format phone number properly
$phone = trim($_POST['phone']);
if (substr($phone, 0, 1) === '0') {
    $phone = '254' . substr($phone, 1);
} elseif (substr($phone, 0, 4) === '+254') {
    $phone = substr($phone, 1);
}
// else assume it's already in 2547... format

$meter_number = $_POST['meter_number'];

// Format phone number
if (substr($phone, 0, 1) === '0') {
    $phone = '254' . substr($phone, 1);
}

$url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$timestamp = date('YmdHis');
$shortcode = '174379';
$passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$password = base64_encode($shortcode . $passkey . $timestamp);
$callback_url = 'https://954e-41-81-49-236.ngrok-free.app/callback.php';

$stkData = [
    'BusinessShortCode' => $shortcode,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $amount,
    'PartyA' => $phone,
    'PartyB' => $shortcode,
    'PhoneNumber' => $phone,
    'CallBackURL' => $callback_url,
    'AccountReference' => $meter_number,
    'TransactionDesc' => 'Smart Meter Token Purchase'
];

if (empty($access_token)) {
    die("ACCESS TOKEN IS EMPTY ❌");
 }
 
// Make the API call
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $access_token"
]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stkData));

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);
?>

<main class="container mt-5">
    <?php if ($err): ?>
        <div class="alert alert-danger"><strong>Error:</strong> <?= $err ?></div>
    <?php else: 
        $res = json_decode($response);
        if (isset($res->ResponseCode) && $res->ResponseCode == "0"): ?>
    <script>
          alert("✅ Payment request sent to your phone.\nPlease enter your M-Pesa PIN to complete.");
          window.location.href = "buy_tokens.php"; // redirect to the buy tokens page (or any page you want)
    </script>

        <?php else: ?>
            <div class="alert alert-danger"><strong>Error:</strong> <?= $res->errorMessage ?? 'Unknown error' ?></div>
        <?php endif; ?>
    <?php endif; ?>
</main>

</body>
</html>
