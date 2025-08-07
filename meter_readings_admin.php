<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';
include 'admin_header.php'; 

// Fetch meter readings
$readings = $conn->query("SELECT meter_readings.id, users.name, meter_readings.reading, meter_readings.reading_date FROM meter_readings JOIN users ON meter_readings.user_id = users.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Meter Readings</title>
    <link rel="stylesheet" href="admin_styles.css">
</head>
<body>
    <h2>Meter Readings</h2>
    <table border="1">
        <tr><th>ID</th><th>User</th><th>Reading (kWh)</th><th>Date</th></tr>
        <?php while ($row = $readings->fetch_assoc()) : ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['reading'] ?></td>
                <td><?= $row['reading_date'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
