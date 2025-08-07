<?php
session_start();
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get total electricity usage for the user
$usage_query = $conn->prepare("SELECT SUM(reading) AS total_usage FROM meter_readings WHERE user_id = ?");
$usage_query->bind_param("i", $user_id);
$usage_query->execute();
$usage_result = $usage_query->get_result()->fetch_assoc();
$total_usage = $usage_result['total_usage'] ?? 0;

// Fetch electricity rate
$rate_query = $conn->query("SELECT rate_per_kwh FROM settings LIMIT 1");
$rate_data = $rate_query->fetch_assoc();
$rate_per_kwh = $rate_data['rate_per_kwh'] ?? 10.50;

// Calculate total bill
$total_bill = $total_usage * $rate_per_kwh;

// Fetch token balance
$query = "SELECT COALESCE(SUM(units), 0) AS token_balance FROM tokens WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$token_balance = $row['token_balance'];
$stmt->close();

// Estimate bill from appliances
$appliance_stmt = $conn->prepare("SELECT power_rating, usage_hours, days_used FROM appliances WHERE user_id = ? AND status = 1");
$appliance_stmt->bind_param("i", $user_id);
$appliance_stmt->execute();
$appliance_result = $appliance_stmt->get_result();

$estimated_kwh = 0;
while ($appliance = $appliance_result->fetch_assoc()) {
    $power_kw = $appliance['power_rating'] / 1000;
    $weekly_usage = $appliance['usage_hours'] * $appliance['days_used'];
    $estimated_kwh += $power_kw * $weekly_usage;
}

$estimated_bill = round($estimated_kwh * $rate_per_kwh);

$clean_estimated_bill = intval(round($estimated_bill));

// Fetch meter number
$meter_stmt = $conn->prepare("SELECT meter_number FROM users WHERE id = ?");
$meter_stmt->bind_param("i", $user_id);
$meter_stmt->execute();
$meter_result = $meter_stmt->get_result()->fetch_assoc();
$meter_number = $meter_result['meter_number'] ?? '';

?>
<main>
    <h2>Electricity Bill</h2>

    <h3>💡 Estimated Weekly Bill Based on Appliance Usage</h3>
    <p><strong>Estimated Energy Usage:</strong> <?= number_format($estimated_kwh, 2) ?> kWh</p>
    <p><strong>Estimated Bill:</strong> <span style="color:red; font-size:20px;"><?= number_format($estimated_bill, 2) ?> KES</span></p>

    <h3>📱 Pay Estimated Bill via M-Pesa</h3>

<?php if ($estimated_bill >= 1): ?>
<form method="post" action="stk_push.php" class="form-group">

    <!-- Send estimated bill amount automatically -->
    <input type="hidden" name="amount" value="<?= $clean_estimated_bill ?>">
    <input type="hidden" name="meter_number" value="<?= htmlspecialchars($meter_number) ?>">
    <input type="hidden" name="payment_method" value="M-Pesa">

    <label for="phone" class="mt-2">Phone Number (e.g. 07...):</label>
    <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter your phone number" required pattern="^07\d{8}$" style="margin: 0 10px;">

    <button type="submit" class="btn btn-success mt-2">Pay Estimated Bill via M-Pesa</button>
</form>
<?php else: ?>
    <p style="color: red; font-weight: bold;">⚡ Your estimated bill is too low to pay with M-Pesa. Please add appliances first.</p>
<?php endif; ?>

</main>

<style>
.buy-tokens-btn, .pay-bill-btn {
    display: inline-block;
    background: #007bff;
    color: white;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 10px;
    border: none;
    cursor: pointer;
}
.pay-bill-btn {
    background: #28a745;
}
.buy-tokens-btn:hover {
    background: #0056b3;
}
.pay-bill-btn:hover {
    background: #218838;
}
</style>

</body>
</html>
