<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $threshold = $_POST['usage_threshold'];
    $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_name = 'usage_threshold'");
    $stmt->bind_param("s", $threshold);
    $stmt->execute();
}

$settings = $conn->query("SELECT setting_value FROM settings WHERE setting_name = 'usage_threshold'");
$current_threshold = $settings->fetch_assoc()['setting_value'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Settings</title>
</head>
<body>
    <h2>System Settings</h2>
    <form method="post">
        <label>Usage Threshold (kWh):</label>
        <input type="number" name="usage_threshold" value="<?= $current_threshold ?>" required>
        <button type="submit">Update</button>
    </form>
</body>
</html>
