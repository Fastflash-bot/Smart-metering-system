<?php
session_start();
include 'header.php';
include 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Predefined appliance data with average power ratings (Watts) and icons
$appliance_data = [
    "Fridge" => ["power" => 100, "icon" => "🧊"],
    "Microwave" => ["power" => 1200, "icon" => "🍽️"],
    "TV" => ["power" => 150, "icon" => "📺"],
    "Washing Machine" => ["power" => 500, "icon" => "🧺"],
    "Iron Box" => ["power" => 1000, "icon" => "🩳"],
    "Heater" => ["power" => 1500, "icon" => "🔥"],
    "Kettle" => ["power" => 1800, "icon" => "☕"],
    "Fan" => ["power" => 75, "icon" => "🌀"]
];

// Electricity rate per kWh
$electricity_rate = 0.20;

// Handle appliance addition
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_appliance'])) {
    $appliance_name = ucfirst(strtolower(trim($_POST['appliance_name'])));
    $power_rating = intval($_POST['power_rating']);
    $usage_minutes = intval($_POST['usage_minutes']);
    $usage_type = $_POST['usage_type'];
    $days_used = intval($_POST['days_used'] ?? 1);

    // Convert minutes to hours
    $usage_hours = $usage_minutes / 60;

    // Adjust days for "Random" usage
    if ($usage_type === "random") {
        $days_used = rand(1, 3);
    }

    // Validate inputs
    if (!empty($appliance_name) && $power_rating > 0 && $usage_minutes > 0) {
        // Calculate estimated usage and cost
        $estimated_usage = ($power_rating * $usage_hours * $days_used * 4) / 1000; // Monthly kWh
        $estimated_cost = $estimated_usage * $electricity_rate;

        // Insert appliance into the database
        $stmt = $conn->prepare("INSERT INTO appliances (user_id, appliance_name, power_rating, usage_hours, days_used, usage_type, status) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("isidis", $user_id, $appliance_name, $power_rating, $usage_hours, $days_used, $usage_type);

        if ($stmt->execute()) {
            $_SESSION['message'] = "✅ Appliance added successfully!";
            header("Location: appliances.php");
            exit();
        } else {
            $message = "❌ Error adding appliance: " . $stmt->error;
        }
    } else {
        $message = "⚠ Please enter valid values for all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Appliance</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        var applianceData = <?= json_encode($appliance_data) ?>;
        var electricityRate = <?= $electricity_rate ?>;

        function suggestPower() {
            var appliance = document.getElementById("appliance_name").value;
            if (applianceData[appliance]) {
                document.getElementById("power_rating").value = applianceData[appliance].power;
            }
            calculateBill();
        }

        function toggleUsageFields() {
            var usageType = document.getElementById("usage_type").value;
            var daysUsedGroup = document.getElementById("days_used_group");
            var confirmationBox = document.getElementById("confirmation_box");

            if (usageType === "random") {
                daysUsedGroup.style.display = "none";
            } else {
                daysUsedGroup.style.display = "block";
            }

            confirmationBox.style.display = (usageType !== "daily") ? "block" : "none";
            calculateBill();
        }

        function calculateBill() {
            var power = parseFloat(document.getElementById("power_rating").value);
            var minutes = parseFloat(document.getElementById("usage_minutes").value);
            var daysUsed = parseFloat(document.getElementById("days_used").value) || 1;
            var usageType = document.getElementById("usage_type").value;

            var hours = minutes / 60;
            var days = (usageType === "random") ? Math.floor(Math.random() * 3) + 1 : daysUsed;
            var estimatedUsage = (power * hours * days * 4) / 1000; // Monthly kWh
            var estimatedCost = estimatedUsage * electricityRate;

            document.getElementById("estimated_bill").innerText = `Estimated Monthly Cost: Kshs${estimatedCost.toFixed(2)}`;
        }
    </script>
</head>
<body>

<div class="container mt-4">
    <div class="card">
        <div class="card-header text-center">➕ Add a New Appliance</div>
        <div class="card-body">
            <?php if (!empty($message)) echo "<div class='alert alert-success'>$message</div>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Appliance Name:</label>
                    <select id="appliance_name" name="appliance_name" class="form-control" onchange="suggestPower()" required>
                        <option value="">-- Select Appliance --</option>
                        <?php foreach ($appliance_data as $appliance => $data) : ?>
                            <option value="<?= $appliance ?>">
                                <?= $data['icon'] . " " . $appliance ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Power Rating (Watts):</label>
                    <input type="number" id="power_rating" name="power_rating" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Usage Type:</label>
                    <select id="usage_type" name="usage_type" class="form-control" onchange="toggleUsageFields()" required>
                        <option value="daily">Daily</option>
                        <option value="occasional">Occasionally</option>
                        <option value="random">Random</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Usage Time Per Day (Minutes):</label>
                    <input type="number" id="usage_minutes" name="usage_minutes" class="form-control" min="1" max="1440" oninput="calculateBill()" required>
                </div>

                <div id="days_used_group" class="mb-3">
                    <label class="form-label">Days Used Per Week:</label>
                    <input type="number" id="days_used" name="days_used" class="form-control" min="1" max="7" oninput="calculateBill()">
                </div>

                <div id="confirmation_box" class="alert alert-warning mt-3" style="display: none;">
                    ⚠ Please confirm: You selected an **occasional/random** usage type. Are you sure about the estimated usage?
                </div>

                <p id="estimated_bill" class="text-danger fw-bold">Estimated Monthly Cost: $0.00</p>

                <button type="submit" name="add_appliance" class="btn btn-primary w-100">Add Appliance</button>
            </form>        
        </div>
    </div>
</div>

</body>
</html>
