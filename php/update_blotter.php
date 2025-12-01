<?php
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];
$status = $_POST['status'];
$details = $_POST['details'];

// Update status and details
$sql = "UPDATE blotter SET status='$status', details='$details' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: ../blotter.php");
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>