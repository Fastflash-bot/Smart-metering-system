<?php
session_start();
include 'config.php'; // Include the database connection
include 'admin_header.php'; 


// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Admins don't have a meter number, so we set it as an empty string
    $meter_number = '';

    // Prepare and bind the correct statement
    $stmt = $conn->prepare("INSERT INTO users (name, email, meter_number, phone, password, role) VALUES (?, ?, ?, ?, ?, 'admin')");
    $stmt->bind_param("sssss", $name, $email, $meter_number, $phone, $password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Admin registration successful! You can now log in.";
        header("Location: admin_login.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: Email or phone might already be in use.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Admin</title>
    <link rel="stylesheet" href="admin_styles.css">
</head>
<body>
    <h2>Register Admin</h2>

    <!-- Display error or success message if any -->
    <?php if (isset($_SESSION['error'])): ?>
        <p style="color:red;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <p style="color:green;"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>

    <!-- Registration Form -->
    <form method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="phone">Phone Number (Safaricom - 2547... format):</label>
        <input type="text" name="phone" id="phone" required pattern="2547[0-9]{8}" placeholder="e.g. 254712345678"><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>

        <button type="submit">Register</button>  
    </form>

    <p>Already have an account? <a href="admin_login.php">Login here</a></p>
</body>
</html>
