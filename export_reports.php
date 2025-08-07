<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="reports.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['User Name', 'Usage (kWh)', 'Billing Amount', 'Payment Date']);

// Fetch data
$query = "SELECT users.name, meter_readings.reading, payments.amount, payments.payment_date 
          FROM users
          LEFT JOIN meter_readings ON users.id = meter_readings.user_id
          LEFT JOIN payments ON users.id = payments.user_id";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
