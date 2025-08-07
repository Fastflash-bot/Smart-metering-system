<?php
session_start();
include 'header.php';
include 'config.php';

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Use prepared statement for security
$stmt = $conn->prepare("SELECT message, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<main>
    <h2>⚠️ Alerts & Warnings</h2>
    
    <?php if ($result->num_rows > 0): ?>
        <ul>
            <?php while ($row = $result->fetch_assoc()) : ?>
                <li><strong><?= $row['created_at'] ?>:</strong> <?= htmlspecialchars($row['message']) ?></li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No alerts at the moment. 🎉</p>
    <?php endif; ?>
</main>
</body>
</html>
