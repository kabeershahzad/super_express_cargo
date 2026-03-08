<?php
include('config.php');

if (isset($_POST['shipment_id']) && isset($_POST['new_status'])) {
    $shipment_id = intval($_POST['shipment_id']); // Ensures shipment_id is an integer
    $new_status = mysqli_real_escape_string($con, $_POST['new_status']); // Prevent SQL injection

    // Check current status
    $query = "SELECT status FROM shipments WHERE shipment_id = $shipment_id";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($row['status'] === 'DELIVERED') {
            echo json_encode(['success' => false, 'message' => 'This shipment has already been delivered.']);
            exit;
        }

        // Update the status
        $update_query = "UPDATE shipments SET status = '$new_status' WHERE shipment_id = $shipment_id";
        if (mysqli_query($con, $update_query)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Shipment not found.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
}
?>
