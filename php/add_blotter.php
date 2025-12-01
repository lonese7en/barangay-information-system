<?php
// 1. Connect
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Capture Data
$date_filed = $_POST['date_filed'];
$complainant = $_POST['complainant'];
$respondent = $_POST['respondent'];
$type = $_POST['type'];
$status = $_POST['status'];
$details = $_POST['details'];

// 3. Insert
$sql = "INSERT INTO blotter (date_filed, complainant, respondent, type, status, details) 
        VALUES ('$date_filed', '$complainant', '$respondent', '$type', '$status', '$details')";

if ($conn->query($sql) === TRUE) {
    // 4. Redirect
    header("Location: ../blotter.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>