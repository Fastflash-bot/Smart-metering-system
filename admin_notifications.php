<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';
include 'admin_header.php'; 


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $message);
    $stmt->execute();
    echo "Notification sent!";
}

// Fetch users
$users = $conn->query("SELECT id, name FROM users WHERE role = 'user'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Notifications</title>
    <link rel="stylesheet" href="admin_styles.css">
</head>
<body>
    <h2>Send Notification</h2>
    <form method="post">
        <label>User:</label>
        <select name="user_id">
            <?php while ($user = $users->fetch_assoc()) : ?>
                <option value="<?= $user['id'] ?>"><?= $user['name'] ?></option>
            <?php endwhile; ?>
        </select><br>
        <label>Message:</label>
        <textarea name="message" required></textarea><br>
        <button type="submit">Send</button>
    </form>
</body>
</html>
