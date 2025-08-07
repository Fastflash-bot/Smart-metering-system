<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
header("Location: login.php");
exit();
}
include 'config.php';
include 'admin_header.php'; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_styles.css">
</head>
<body>
    <h2>Welcome, Admin</h2>
    <nav>
        <ul>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="reports.php">View Reports</a></li>
            <li><a href="meter_readings_admin.php">Manage Meter Readings</a></li>
            <li><a href="admin_notifications.php">Manage Notifications</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</main>
</body>
</html>
