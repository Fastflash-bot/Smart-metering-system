<?php
include 'header.php';
include 'config.php';

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT amount, payment_method, payment_date FROM payments WHERE user_id = $user_id ORDER BY payment_date DESC");
?>

<main>
    <h2>Billing History</h2>
    <table>
        <tr><th>Amount (Ksh)</th><th>Method</th><th>Date</th></tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
            <tr><td><?= $row['amount'] ?></td><td><?= $row['payment_method'] ?></td><td><?= $row['payment_date'] ?></td></tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>
