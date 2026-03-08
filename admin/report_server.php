<?php
require 'config.php'; // DB connection

header('Content-Type: application/json');

// Inputs
$userid = $_POST['userid'] ?? 0;
$limit = (int) ($_POST['length'] ?? 10);
$start = (int) ($_POST['start'] ?? 0);
$draw = (int) ($_POST['draw'] ?? 1);
$search = $_POST['search']['value'] ?? '';
$orderIndex = $_POST['order'][0]['column'] ?? 0;
$orderDir = $_POST['order'][0]['dir'] ?? 'asc';

// Column mapping for ordering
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
$orderDir = ($orderDir === 'asc') ? 'ASC' : 'DESC';

// Get total records count for this user
$query = "SELECT COUNT(*) 
          FROM shipments s 
          JOIN users u ON LOWER(TRIM(s.destination)) = LOWER(TRIM(u.city)) 
          WHERE u.userid = ?";

$stmt = $con->prepare($query);
if (!$stmt) {
    die(json_encode(["error" => "Prepare failed: " . $con->error]));
}
$stmt->bind_param("i", $userid);
$stmt->execute();
$stmt->bind_result($totalData);
$stmt->fetch();
$stmt->close();

$totalFiltered = $totalData;

// Search handling
$searchCondition = "";
$params = [$userid];
$types = "i";

if (!empty($search)) {
    $searchCondition = " AND (s.receipt_no LIKE ? OR s.shipper_name LIKE ? OR s.consignee_name LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
    $types .= "sss";

    // Get total filtered count
    $query = "SELECT COUNT(*) 
              FROM shipments s 
              JOIN users u ON LOWER(TRIM(s.destination)) = LOWER(TRIM(u.city)) 
              WHERE u.userid = ? $searchCondition";

    $stmt = $con->prepare($query);
    if (!$stmt) {
        die(json_encode(["error" => "Prepare failed: " . $con->error]));
    }

    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stmt->bind_result($totalFiltered);
    $stmt->fetch();
    $stmt->close();
}

// Final data fetch (use s.destination = u.city to stay consistent)
$sql = "SELECT s.shipment_id, s.origin, s.destination, s.receipt_no, s.date, s.status, 
               s.shipper_name, s.shipper_contact, s.consignee_name, s.consignee_contact, 
               s.weight, s.pieces, s.mode_of_payment, s.rate, s.local_charges, s.packing, 
               s.total_amount, s.office, s.address
        FROM shipments s
        JOIN users u ON LOWER(TRIM(s.destination)) = LOWER(TRIM(u.city))
        WHERE u.userid = ? $searchCondition
        ORDER BY $orderCol $orderDir
        LIMIT $start, $limit";

$stmt = $con->prepare($sql);
if (!$stmt) {
    die(json_encode(["error" => "Prepare failed: " . $con->error]));
}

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
    "draw" => $draw,
    "recordsTotal" => $totalData,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
]);
?>
