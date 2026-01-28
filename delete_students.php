<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input
    $sql = "DELETE FROM users WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}


header("Location: manage_students.php");
exit();
?>

