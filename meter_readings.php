<?php
include 'config.php'; // Ensure database connection is included

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle form submission to insert new meter readings
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['reading'])) {
        $reading = $_POST['reading'];

        // Insert the meter reading into the database
        $stmt = $conn->prepare("INSERT INTO meter_readings (user_id, reading) VALUES (?, ?)");
        $stmt->bind_param("id", $user_id, $reading);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Meter reading saved successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red;'>Please enter a valid meter reading.</p>";
    }
}

// Fetch meter readings for display
$stmt = $conn->prepare("SELECT reading, reading_date FROM meter_readings WHERE user_id = ? ORDER BY reading_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include 'header.php'; ?>
<main>
    <h2>Electricity Usage</h2>

    <!-- Form to Input New Readings -->
    <form method="post">
        <label for="reading">Enter New Meter Reading (kWh):</label>
        <input type="number" name="reading" step="0.01" required>
        <button type="submit">Submit</button>
    </form>

    <!-- Table to Display Readings -->
    <table border="1">
        <tr><th>Reading (kWh)</th><th>Date</th></tr>
        <?php while ($row = $result->fetch_assoc()) : ?>
            <tr><td><?= $row['reading'] ?></td><td><?= $row['reading_date'] ?></td></tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>

