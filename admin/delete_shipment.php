<?php
include('config.php');

// Check if the user is logged in
if (!isset($_SESSION['userid'])) {
    echo "You must be logged in to perform this action.";
    exit();
}

// Check if shipment ID is passed via GET
if (isset($_GET['shipment_id'])) {
    $shipment_id = $_GET['shipment_id'];

    // Prepare SQL query to delete shipment
    $query = "DELETE FROM shipments WHERE shipment_id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "i", $shipment_id);

    if (mysqli_stmt_execute($stmt)) {
        echo "Shipment deleted successfully.";
    } else {
        echo "Error deleting shipment.";
    }
} else {
    echo "Shipment ID is missing.";
}

mysqli_close($con);
?>
