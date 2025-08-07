<?php
include 'header.php';
include 'config.php';

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT message, created_at FROM notifications WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<main>
    <h2>Notifications</h2>
    <ul>
        <?php while ($row = $result->fetch_assoc()) : ?>
            <li><strong><?= $row['created_at'] ?>:</strong> <?= $row['message'] ?></li>
        <?php endwhile; ?>
    </ul>
</main>
</body>
</html>
