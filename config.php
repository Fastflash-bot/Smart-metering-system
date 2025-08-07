<?php
$host = "localhost";
$dbname = "project_db"; // UPDATED DATABASE NAME
$username = "root"; // Change if needed
$password = ""; // Change if needed

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
