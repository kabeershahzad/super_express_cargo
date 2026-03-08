<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receipt_no'])) {
    $receipt_no = $_POST['receipt_no'];

    $query = "SELECT COUNT(*) as count FROM shipments WHERE receipt_no = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, 's', $receipt_no);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);

    if ($count > 0) {
        echo 'exists';
    } else {
        echo 'not_exists';
    }
}
?>
