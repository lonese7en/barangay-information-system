<?php
// 1. CONNECT TO DATABASE
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

// Check if connection failed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$captain = $_POST['captain_name'];
$secretary = $_POST['sec_name'];
$treasurer = $_POST['treas_name'];
$address = $_POST['brgy_address'];

$sql = "UPDATE settings 
        SET captain = '$captain', 
            secretary = '$secretary', 
            treasurer = '$treasurer', 
            address = '$address' 
        WHERE id = 1";

// 4. EXECUTE AND REDIRECT
if ($conn->query($sql) === TRUE) {
    header("Location: ../settings.php");
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>