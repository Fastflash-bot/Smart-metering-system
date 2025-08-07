<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Prepare query to get usage for THIS week and LAST week
$sql = "
SELECT 
    a.appliance_name,
    SUM(CASE WHEN YEARWEEK(u.usage_date, 1) = YEARWEEK(NOW(), 1) THEN u.energy_used ELSE 0 END) AS this_week_usage,
    SUM(CASE WHEN YEARWEEK(u.usage_date, 1) = YEARWEEK(NOW(), 1) - 1 THEN u.energy_used ELSE 0 END) AS last_week_usage
FROM appliance_usage_log u
JOIN appliances a ON u.appliance_id = a.id
WHERE a.user_id = ?
GROUP BY a.appliance_name
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
