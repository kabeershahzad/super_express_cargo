<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and fetch form data
    $shipment_id = $_POST['shipment_id'] ?? '';
    $shipper_name = $_POST['shipper_name'] ?? '';
    $shipper_contact = $_POST['shipper_contact'] ?? '';
    $consignee_name = $_POST['consignee_name'] ?? '';
    $consignee_contact = $_POST['consignee_contact'] ?? '';
    $status = $_POST['status'] ?? '';
    $mode_of_payment = $_POST['mode_of_payment'] ?? '';
    $weight = $_POST['weight'] ?? 0;
    $pcs = $_POST['pieces'] ?? 0;
    $rate = $_POST['rate'] ?? 0;
    $packing = $_POST['packing'] ?? 0;
    $local = $_POST['local_charges'] ?? 0;
    $amount = $_POST['amount'] ?? 0;
    $date = $_POST['date'] ?? '';
    $destination = $_POST['destination'] ?? '';
    $old_receipt_no = $_POST['receipt_no'] ?? '';

    // Update receipt number based on destination
    $new_receipt_no = updateReceiptNumber($old_receipt_no, $destination);

    // Prepare the update query
    $query = "UPDATE shipments SET
        shipper_name = ?, 
        shipper_contact = ?, 
        consignee_name = ?, 
        consignee_contact = ?, 
        status = ?, 
        mode_of_payment = ?, 
        weight = ?, 
        pieces = ?, 
        rate = ?, 
        packing = ?, 
        local_charges = ?, 
        total_amount = ?, 
        date = ?, 
        destination = ?, 
        receipt_no = ?
        WHERE shipment_id = ?";

    $stmt = mysqli_prepare($con, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sssssssssssssssi',
            $shipper_name, 
            $shipper_contact, 
            $consignee_name, 
            $consignee_contact,
            $status, 
            $mode_of_payment, 
            $weight, 
            $pcs, 
            $rate,
            $packing, 
            $local, 
            $amount, 
            $date, 
            $destination, 
            $new_receipt_no, 
            $shipment_id
        );

        if (mysqli_stmt_execute($stmt)) {
            invalidateReceiptPdfCache($old_receipt_no);
            if ($new_receipt_no !== $old_receipt_no) {
                invalidateReceiptPdfCache($new_receipt_no);
            }
            echo 'success';
        } else {
            echo 'error: ' . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo 'error: ' . mysqli_error($con);
    }
}

// Function to update the receipt number format
function updateReceiptNumber($old_receipt_no, $destination) {
    $lastDashIndex = strrpos($old_receipt_no, '-');
    if ($lastDashIndex !== false) {
        return substr($old_receipt_no, 0, $lastDashIndex + 1) . $destination;
    }
    return $old_receipt_no;
}

function invalidateReceiptPdfCache($receipt_no) {
    $safeReceiptNo = preg_replace('/[^A-Za-z0-9._-]/', '', (string)$receipt_no);
    if ($safeReceiptNo === '') {
        return;
    }

    $pdfPath = __DIR__ . '/receipts/' . $safeReceiptNo . '.pdf';
    if (is_file($pdfPath)) {
        unlink($pdfPath);
    }
}
?>
