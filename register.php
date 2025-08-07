<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $meter_number = trim($_POST['meter_number']);
    $phone = trim($_POST['phone']); // new field
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, meter_number, phone, password, role) VALUES (?, ?, ?, ?, ?, 'user')");
    $stmt->bind_param("sssss", $name, $email, $meter_number, $phone, $password);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Registration successful! You can now log in.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: Email, phone, or meter number might already be in use.";
    }
}
?>

<?php include 'header.php'; ?>
<main>
    <h2>User Registration</h2>

    <?php if (isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Meter Number:</label>
        <input type="text" name="meter_number" required>

        <label>Phone Number (Safaricom - 2547... format):</label>
        <input type="text" name="phone" required pattern="2547[0-9]{8}" placeholder="e.g. 254712345678">

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</main>
</body>
</html>
