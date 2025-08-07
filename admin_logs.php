<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';
include 'admin_header.php';


$logs = $conn->query("SELECT admin_logs.*, users.name FROM admin_logs JOIN users ON admin_logs.admin_id = users.id ORDER BY log_time DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Logs</title>
    <link rel="stylesheet" href="admin_styles.css">
</head>
<body>
    <h2>Admin Activity Logs</h2>
    <table border="1">
        <tr><th>Admin</th><th>Action</th><th>Timestamp</th></tr>
        <?php while ($log = $logs->fetch_assoc()) : ?>
            <tr>
                <td><?= $log['name'] ?></td>
                <td><?= $log['action'] ?></td>
                <td><?= $log['log_time'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
