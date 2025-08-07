<?php
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$tokens_per_ksh = 5 / 100;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $meter_number = $_POST['meter_number'];

    $tokens_to_add = $amount * $tokens_per_ksh;

    // Simulate token purchase (real M-Pesa API call goes here later)
    $stmt = $conn->prepare("INSERT INTO tokens (user_id, units_purchased, units) VALUES (?, ?, ?)");
    $stmt->bind_param("idd", $user_id, $amount, $tokens_to_add);
    $stmt->execute();

    header("Location: buy_tokens.php?success=You purchased $tokens_to_add tokens for Ksh $amount via $payment_method.");
    exit();
}

// Get token balance
$token_query = $conn->prepare("SELECT SUM(units) AS token_balance FROM tokens WHERE user_id = ?");
$token_query->bind_param("i", $user_id);
$token_query->execute();
$token_result = $token_query->get_result()->fetch_assoc();
$token_balance = $token_result['token_balance'] ?? 0;
?>

<main class="container mt-4">
    <h2>Buy Tokens</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <p><strong>Your Token Balance:</strong> <?= number_format($token_balance, 2) ?> tokens</p>

    <form method="post" action="stk_push.php" class="form-group">
        <label for="amount">Amount (Ksh):</label>
        <input type="number" name="amount" id="amount" class="form-control" required min="100" step="100">

        <label for="meter_number" class="mt-2">Meter Number:</label>
        <input type="text" name="meter_number" id="meter_number" class="form-control" placeholder="Enter your meter number" required>

        <label for="phone" class="mt-2">Phone Number (e.g. 07...):</label>
        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter your phone number" required pattern="^07\d{8}$">

        <label for="payment_method" class="mt-2">Payment Method:</label>
        <select name="payment_method" id="payment_method" class="form-control">
            <option value="M-Pesa">M-Pesa</option>
        </select>

        <button type="submit" class="btn btn-primary mt-3">Buy Tokens</button>
    </form>
</main>
