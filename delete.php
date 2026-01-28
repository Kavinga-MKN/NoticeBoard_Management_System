<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM notices WHERE notice_id = $id";

    if ($conn->query($sql) === TRUE) {
		
        echo "Record deleted successfully";

    } else {
        echo "Error: " . $conn->error;
    }
}

header("Location: admin_dashboard.php");
exit();
?>
