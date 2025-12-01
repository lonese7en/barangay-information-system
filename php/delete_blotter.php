<?php
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM blotter WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../blotter.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>