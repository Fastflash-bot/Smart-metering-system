<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';
include 'admin_header.php'; 


// Fetch users
$result = $conn->query("SELECT id, name, email, role, account_status FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="admin_styles.css">

</head>
<body>
    <h2>Manage Users</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($user = $result->fetch_assoc()) : ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['role'] ?></td>
                <td><?= ucfirst($user['account_status']) ?></td>
                <td>
                    <?php if ($user['role'] !== 'admin') : ?>
                        <?php if ($user['account_status'] === 'active') : ?>
                            <a href="deactivate_user.php?id=<?= $user['id'] ?>">Deactivate</a>
                        <?php else : ?>
                            <a href="reactivate_user.php?id=<?= $user['id'] ?>">Reactivate</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
