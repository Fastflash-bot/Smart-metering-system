<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Metering System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="kplc_logo.png" alt="KPLC Logo" class="logo">
        </div>
        
    <div class="title-container">
        <h1 class="system-title">Smart Metering System</h1> <!-- 👈 Moved title outside logo -->
        </div>
    </header>

    <nav class="topnav">
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="meter_readings.php">Meter Readings</a></li>
            <li><a href="billing.php">Billing</a></li>
            <li><a href="billing_history.php">Billing History</a></li>
            <li><a href="payment.php">Payments</a></li>
            <li><a href="buy_tokens.php">Buy Tokens</a></li>
            <li><a href="appliances.php">View Appliances</a></li>
            <li><a href="add_appliance.php">Add Appliance</a></li>
            <li><a href="reports.php">Usage Reports</a></li>
            <li><a href="notifications.php">Notifications</a></li>
            <li><a href="alerts.php">Alerts</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="logout.php" class="logout-link">Logout</a></li>
        </ul>
    </nav>
