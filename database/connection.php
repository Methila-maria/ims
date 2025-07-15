<?php
$servername = "localhost";
$username = "ims_user"; // Replace with actual database username
$password = "ims123"; // Replace with actual database password
$dbname = "your_database_name"; // Replace with actual database name

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>


