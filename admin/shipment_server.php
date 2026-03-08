<?php
require 'config.php'; // DB connection

header('Content-Type: application/json');

// Default values to avoid warnings
$userid = $_POST['userid'] ?? 0;
$limit = $_POST['length'] ?? 10;
$start = $_POST['start'] ?? 0;
$draw = $_POST['draw'] ?? 1;
$search = $_POST['search']['value'] ?? '';
$orderIndex = $_POST['order'][0]['column'] ?? 0;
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

// Validate column index
$orderCol = $columns[$orderIndex] ?? 'shipment_id';

// Total record count (no filtering)
$stmt = $con->prepare("SELECT COUNT(*) FROM shipments s JOIN users u ON s.origin = u.city WHERE u.userid = ?");
$stmt->bind_param("i", $userid);
$stmt->execute();
$stmt->bind_result($totalData);
$stmt->fetch();
$stmt->close();
$totalFiltered = $totalData;

// Search filtering
$searchCondition = "";
$bindSearch = [];

if (!empty($search)) {
    $search = "%$search%";
    $searchCondition = " AND (
        s.receipt_no LIKE ? OR 
        s.shipper_name LIKE ? OR 
        s.consignee_name LIKE ?
    )";
    $bindSearch = array_fill(0, 3, $search); // 3 search fields
}

// Query with filtering, ordering, and pagination
$sql = "SELECT s.* FROM shipments s
        JOIN users u ON s.origin = u.city
        WHERE u.userid = ? $searchCondition
        ORDER BY $orderCol $orderDir
        LIMIT ?, ?";
$stmt = $con->prepare($sql);

// Build binding types and values
$types = "i"; // for userid
$params = [$userid];

if (!empty($searchCondition)) {
    $types .= str_repeat("s", count($bindSearch)); // ✅ Correct binding count
    $params = array_merge($params, $bindSearch);
}

$types .= "ii"; // for LIMIT ?, ?
$params[] = $start;
$params[] = $limit;

// Bind and execute
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Prepare data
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
    "draw" => intval($draw),
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
]);
?>
