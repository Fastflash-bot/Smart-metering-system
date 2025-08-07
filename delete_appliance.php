<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Ensure the appliance belongs to the logged-in user
    $stmt = $conn->prepare("DELETE FROM appliances WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        header("Location: appliances.php"); // Redirect back to appliances page
        exit();
    } else {
        echo "Error deleting appliance.";
    }
    $stmt->close();
}
?>
