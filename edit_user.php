<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($name, $email, $role);
    $stmt->fetch();
} else {
    header("Location: manage_users.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = $_POST['name'];
    $new_email = $_POST['email'];
    $new_role = $_POST['role'];

    $update_stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
    $update_stmt->bind_param("sssi", $new_name, $new_email, $new_role, $id);

    if ($update_stmt->execute()) {
        header("Location: manage_users.php");
    } else {
        echo "Error updating user!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $name ?>" required><br>
        <label>Email:</label>
        <input type="email" name="email" value="<?= $email ?>" required><br>
        <label>Role:</label>
        <select name="role">
            <option value="user" <?= $role == 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
