<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    exit(); // Stop if user is not logged in
}

$user_id = $_SESSION['user_id'];

// Get user's custom threshold
$stmt = $conn->prepare("SELECT usage_threshold FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$threshold = $result->fetch_assoc()['usage_threshold'];

// Fetch recent meter readings
$stmt = $conn->prepare("SELECT reading FROM meter_readings WHERE user_id = ? ORDER BY reading_date DESC LIMIT 2");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$readings = [];
while ($row = $result->fetch_assoc()) {
    $readings[] = $row['reading'];
}

if (count($readings) < 2) {
    exit();
}

$latest_reading = $readings[0];
$previous_reading = $readings[1];

if ($latest_reading > $threshold) {
    $alert_message = "⚠️ High Electricity Usage: Your usage exceeded $threshold kWh!";
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $alert_message);
    $stmt->execute();
}

$stmt->close();
?>
