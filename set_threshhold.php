<?php
session_start();
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_threshold = intval($_POST['threshold']);
    $stmt = $conn->prepare("UPDATE users SET usage_threshold = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_threshold, $user_id);
    $stmt->execute();
    $message = "Threshold updated successfully!";
}

// Get current threshold
$stmt = $conn->prepare("SELECT usage_threshold FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$current_threshold = $result->fetch_assoc()['usage_threshold'];
?>

<main>
    <h2>⚙️ Set Electricity Usage Threshold</h2>
    <?php if (isset($message)) echo "<p>$message</p>"; ?>
    <form method="POST">
        <label for="threshold">Set Usage Threshold (kWh):</label>
        <input type="number" name="threshold" value="<?= $current_threshold ?>" required>
        <button type="submit">Save</button>
    </form>
</main>

</body>
</html>
