<?php
// 1. Connect
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Capture Data (fields used by settings.php form)
$fullname = isset($_POST['fullname']) ? $_POST['fullname'] : '';
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : ''; // TODO: hash in production
$role = isset($_POST['role']) ? $_POST['role'] : 'Administrator';

// 3. Insert SQL (basic — keep for local/dev use)
$sql = "INSERT INTO users (fullname, username, password, role) 
    VALUES ('$fullname', '$username', '$password', '$role')";

// 4. Execute and Redirect
if ($conn->query($sql) === TRUE) {
    header("Location: ../settings.php");
    exit;
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>