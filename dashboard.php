<?php
session_start();
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch token balance
$query = "SELECT COALESCE(SUM(units), 0) AS token_balance FROM tokens WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$token_balance = $row['token_balance'] ?? 0;
$stmt->close();

// Fetch appliances
$stmt = $conn->prepare("SELECT power_rating, usage_hours, days_used FROM appliances WHERE user_id = ? AND status = 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$appliances = [];
while ($row = $result->fetch_assoc()) {
    $appliances[] = $row;
}
$stmt->close();

// Now fake last 7 days (today to 6 days ago)
$dates = [];
$readings = [];

$total_usage = 0; // Variable to store total usage

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[] = $date;

    $daily_kwh = 0;
    foreach ($appliances as $appliance) {
        $power_kw = $appliance['power_rating'] / 1000; // Convert watts to kilowatts
        $hours_per_day = $appliance['usage_hours'];
        $daily_kwh += $power_kw * $hours_per_day;
    }
    $readings[] = round($daily_kwh, 2); // Round to 2 decimal places

    $total_usage += $daily_kwh; // Add to total usage
}

// Format the total usage to 2 decimal places
$total_usage = round($total_usage, 2);
?>

<main>
    <h2>📊 Electricity Usage Insights</h2>

    <!-- Display total usage for the week -->
    <h3>🔥 <?= $total_usage ?> kWh used this week.</h3>

    <h3>🔋 Token Balance: <?= number_format($token_balance, 2) ?> tokens</h3>

    <?php if ($token_balance <= 5): ?>
        <p style="color: red; font-weight: bold;">⚠ Warning: Low token balance! <a href="buy_tokens.php">Buy more tokens</a> to avoid disconnection.</p>
    <?php endif; ?>

    <?php if (empty($dates) || empty($readings)): ?>
        <p style="color:red;">No electricity usage data found.</p>
    <?php else: ?>
        <canvas id="usageChart"></canvas>
    <?php endif; ?>
</main>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var ctx = document.getElementById('usageChart').getContext('2d');

    var dates = <?= json_encode($dates) ?>;
    var readings = <?= json_encode($readings) ?>;

    if (dates.length === 0 || readings.length === 0) {
        ctx.font = "16px Arial";
        ctx.fillText("No data available", 50, 50);
        return;
    }

    // Create gradient
    var gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(75, 192, 192, 0.4)');
    gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [{
                label: 'Estimated Electricity Usage (kWh)',
                data: readings,
                backgroundColor: gradient,
                borderColor: 'rgb(75, 192, 192)',
                pointBackgroundColor: 'rgb(75, 192, 192)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgb(75, 192, 192)',
                tension: 0.4,
                fill: true,
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: 'black',
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.7)',
                    titleFont: { size: 14 },
                    bodyFont: { size: 16 },
                    bodySpacing: 6,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    padding: 10,
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: 'black',
                        font: { size: 14 }
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    ticks: {
                        color: 'black',
                        font: { size: 14 }
                    },
                    grid: {
                        color: 'rgba(200,200,200,0.2)'
                    }
                }
            }
        }
    });
});
</script>

</body>
</html>
