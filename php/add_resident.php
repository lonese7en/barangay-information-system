<?php
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture separate inputs
$lastname = $_POST['lastname'];
$firstname = $_POST['firstname'];
$middle = $_POST['middle'];
$age = $_POST['age'];
$purok = $_POST['purok'];
$status = $_POST['status'];

// Insert into SEPARATE columns
$sql = "INSERT INTO residents (lastname, firstname, middle, age, purok, status) 
        VALUES ('$lastname', '$firstname', '$middle', '$age', '$purok', '$status')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../resident.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>