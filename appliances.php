<?php
session_start();
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch active appliances
$stmt = $conn->prepare("SELECT id, appliance_name, power_rating, usage_hours, days_used, created_at FROM appliances WHERE user_id = ? AND status = 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$appliances = $result->fetch_all(MYSQLI_ASSOC);

// After fetching appliances:
foreach ($appliances as $appliance) {
    $appliance_name = $appliance['appliance_name'];
    $power_kw = $appliance['power_rating'] / 1000;
    $weekly_usage = $appliance['usage_hours'] * ($appliance['days_used'] ?? 7);

    $usage_kwh = $power_kw * $weekly_usage;
    $week_start = date('Y-m-d', strtotime('monday this week'));

    // Insert or update usage log
    $stmt = $conn->prepare("
        INSERT INTO appliance_usage_log (user_id, appliance_name, week_start, usage_kwh)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE usage_kwh = VALUES(usage_kwh)
    ");
    $stmt->bind_param("issd", $user_id, $appliance_name, $week_start, $usage_kwh);
    $stmt->execute();
}

// Redirect if user has no appliances
if (count($appliances) === 0) {
    header("Location: add_appliance.php");
    exit();
}

// Handle appliance deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("UPDATE appliances SET status=0 WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();
    header("Location: appliances.php"); // Refresh page after deletion
    exit();
}

// Estimate the bill from appliances
$rate_query = $conn->query("SELECT rate_per_kwh FROM settings LIMIT 1");
$rate_data = $rate_query->fetch_assoc();
$rate_per_kwh = $rate_data['rate_per_kwh'] ?? 10.50; // Default if not set

$estimated_kwh = 0;
foreach ($appliances as $appliance) {
    $power_kw = $appliance['power_rating'] / 1000; // Convert Watts to Kilowatts
    $weekly_usage = $appliance['usage_hours'] * ($appliance['days_used'] ?? 7); // Default 7 days if missing
    $estimated_kwh += $power_kw * $weekly_usage;
}

$estimated_bill = $estimated_kwh * $rate_per_kwh;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appliances</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">📋 My Appliances</h2>

    <div class="card p-3">
        <h4 class="text-center">📌 Added Appliances</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Appliance</th>
                    <th>Power (W)</th>
                    <th>Usage (Hours/Day)</th>
                    <th>Added On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appliances as $appliance) : ?>
                    <tr>
                        <td><?= htmlspecialchars($appliance['appliance_name']) ?></td>
                        <td><?= htmlspecialchars($appliance['power_rating']) ?> W</td>
                        <td><?= htmlspecialchars($appliance['usage_hours']) ?> hours</td>
                        <td><?= htmlspecialchars($appliance['created_at']) ?></td>
                        <td>
                            <a href="appliances.php?delete_id=<?= $appliance['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this appliance?')">❌ Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- 🧮 Estimated Bill Section -->
    <div class="card mt-4 p-3">
        <h4 class="text-center">💡 Estimated Weekly Usage and Bill</h4>
        <p class="text-center"><strong>Estimated Weekly Energy Usage:</strong> <?= number_format($estimated_kwh, 2) ?> kWh</p>
        <p class="text-center"><strong>Estimated Weekly Bill:</strong> <span style="color: green; font-size: 20px;"><?= number_format($estimated_bill, 2) ?> KES</span></p>
    </div>

    <div class="text-center mt-4">
        <a href="add_appliance.php" class="btn btn-primary">➕ Add Another Appliance</a>
    </div>
</div>

</body>
</html>
