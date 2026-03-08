<?php
require 'config.php';

header('Content-Type: application/json');

$userid = (int) ($_POST['userid'] ?? 0);
$limit = (int) ($_POST['length'] ?? 10);
$start = (int) ($_POST['start'] ?? 0);
$draw = (int) ($_POST['draw'] ?? 1);
$search = $_POST['search']['value'] ?? '';
$orderIndex = (int) ($_POST['order'][0]['column'] ?? 0);
$orderDir = $_POST['order'][0]['dir'] ?? 'asc';

$columns = [
    0 => 'shipment_id',
    1 => 'origin',
    2 => 'destination',
    3 => 'receipt_no',
    4 => 'date',
    5 => 'status',
    6 => 'shipper_name',
    7 => 'shipper_contact',
    8 => 'consignee_name',
    9 => 'consignee_contact',
    10 => 'weight',
    11 => 'pieces',
    12 => 'mode_of_payment',
    13 => 'rate',
    14 => 'local_charges',
    15 => 'packing',
    16 => 'total_amount',
    17 => 'office',
    18 => 'address',
];

$orderCol = $columns[$orderIndex] ?? 'shipment_id';
$orderDir = strtolower($orderDir) === 'asc' ? 'ASC' : 'DESC';

$countSql = "SELECT COUNT(*)
             FROM shipments s
             JOIN users u ON s.origin = u.city
             WHERE u.userid = ?";
$countStmt = $con->prepare($countSql);
$countStmt->bind_param("i", $userid);
$countStmt->execute();
$countStmt->bind_result($totalData);
$countStmt->fetch();
$countStmt->close();

$searchCondition = '';
$bindSearch = [];
$searchTypes = '';
$totalFiltered = $totalData;

if ($search !== '') {
    $searchCondition = " AND (
        s.receipt_no LIKE ? OR
        s.shipper_name LIKE ? OR
        s.consignee_name LIKE ?
    )";
    $searchParam = "%{$search}%";
    $bindSearch = [$searchParam, $searchParam, $searchParam];
    $searchTypes = "sss";

    $filteredSql = "SELECT COUNT(*)
                    FROM shipments s
                    JOIN users u ON s.origin = u.city
                    WHERE u.userid = ? {$searchCondition}";
    $filteredStmt = $con->prepare($filteredSql);
    $filteredTypes = "i" . $searchTypes;
    $filteredParams = array_merge([$userid], $bindSearch);
    $filteredStmt->bind_param($filteredTypes, ...$filteredParams);
    $filteredStmt->execute();
    $filteredStmt->bind_result($totalFiltered);
    $filteredStmt->fetch();
    $filteredStmt->close();
}

$sql = "SELECT s.*
        FROM shipments s
        JOIN users u ON s.origin = u.city
        WHERE u.userid = ? {$searchCondition}
        ORDER BY {$orderCol} {$orderDir}
        LIMIT ?, ?";
$stmt = $con->prepare($sql);

$types = "i" . $searchTypes . "ii";
$params = array_merge([$userid], $bindSearch, [$start, $limit]);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        $row['shipment_id'],
        $row['origin'],
        $row['destination'],
        $row['receipt_no'],
        date('d-m-Y', strtotime($row['date'])),
        $row['status'],
        $row['shipper_name'],
        $row['shipper_contact'],
        $row['consignee_name'],
        $row['consignee_contact'],
        $row['weight'],
        $row['pieces'],
        $row['mode_of_payment'],
        $row['rate'],
        $row['local_charges'],
        $row['packing'],
        $row['total_amount'],
        $row['office'],
        $row['address']
    ];
}

echo json_encode([
    'draw' => $draw,
    'recordsTotal' => (int) $totalData,
    'recordsFiltered' => (int) $totalFiltered,
    'data' => $data
]);
?>
