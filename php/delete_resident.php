<?php
// 1. Connect to Database
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Check if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 3. Delete Query
    // CRITICAL: Ensure this says DELETE FROM, not INSERT INTO
    $sql = "DELETE FROM residents WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // 4. Redirect back to resident list
        header("Location: ../resident.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No ID provided.";
}

$conn->close();
?>