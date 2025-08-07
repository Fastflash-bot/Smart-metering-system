<?php
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get total bill
$usage_query = $conn->prepare("SELECT SUM(reading) AS total_usage FROM meter_readings WHERE user_id = ?");
$usage_query->bind_param("i", $user_id);
$usage_query->execute();
$usage_result = $usage_query->get_result()->fetch_assoc();
$total_usage = $usage_result['total_usage'] ?? 0;

$rate_query = $conn->query("SELECT rate_per_kwh FROM settings LIMIT 1");
$rate_data = $rate_query->fetch_assoc();
$rate_per_kwh = $rate_data['rate_per_kwh'] ?? 10.50;

$total_bill = $total_usage * $rate_per_kwh;

// Fetch user's token balance
$token_query = $conn->prepare("SELECT SUM(units) AS token_balance FROM tokens WHERE user_id = ?");
$token_query->bind_param("i", $user_id);
$token_query->execute();
$token_result = $token_query->get_result()->fetch_assoc();
$token_balance = $token_result['token_balance'] ?? 0;

// Define token conversion rate
$tokens_per_ksh = 5 / 100; // 5 tokens for 100 Ksh → 0.05 tokens per Ksh

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];

    // Convert Ksh to tokens
    $tokens_to_add = $amount * $tokens_per_ksh;

    // Add tokens to the user's account
    $stmt = $conn->prepare("INSERT INTO tokens (user_id, units_purchased, units) VALUES (?, ?, ?)");
    $stmt->bind_param("idd", $user_id, $amount, $tokens_to_add);
    $stmt->execute();

    // Redirect to billing with success message
    header("Location: billing.php?success=Payment of Ksh $amount via $payment_method was successful! $tokens_to_add tokens added.");
    exit();
}
?>

<main>
    <h2>Make a Payment</h2>

    <p><strong>Your Token Balance:</strong> <?= number_format($token_balance, 2) ?> tokens</p>
    <p><strong>Total Bill:</strong> <span style="color:red;"><?= number_format($total_bill, 2) ?> KES</span></p>

    <form method="post">
        <label>Amount (Ksh):</label>
        <input type="number" name="amount" required>
        <label>Payment Method:</label>
        <select name="payment_method">
            <option value="M-Pesa">M-Pesa</option>
        </select>
        <button type="submit">Pay</button>
    </form>
</main>
</body>
</html>
