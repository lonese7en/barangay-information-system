<?php
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the ID (hidden input) and the new data
$id = $_POST['resident_id'];
$lastname = $_POST['lastname'];
$firstname = $_POST['firstname'];
$middle = $_POST['middle'];
$age = $_POST['age'];
$purok = $_POST['purok'];
$status = $_POST['status'];

// Update the record
$sql = "UPDATE residents 
        SET lastname='$lastname', firstname='$firstname', middle='$middle', 
            age='$age', purok='$purok', status='$status' 
        WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: ../resident.php");
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>