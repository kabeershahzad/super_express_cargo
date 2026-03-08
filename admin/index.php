<?php
include('config.php');

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header('location:login.php');
    exit();
}

$userid = $_SESSION['userid'];
$name = $_SESSION['name'];
$office = $_SESSION['office'];

// Fetch total COD this month
$sql = $con->prepare("SELECT SUM(s.total_amount) AS totalcod 
                      FROM shipments s
                      JOIN users u ON s.origin = u.city
                      WHERE u.userid = ? 
                      AND s.mode_of_payment = 'COD'
                      AND MONTH(s.date) = MONTH(CURDATE()) 
                      AND YEAR(s.date) = YEAR(CURDATE())");
$sql->bind_param("i", $userid);
$sql->execute();
$result = $sql->get_result();
$row = $result->fetch_assoc();
$totalCod = $row['totalcod'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Super Express Cargo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" href="./images/super-express-cargo.ico">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* Global */
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh; /* full viewport height */
    font-family: 'Manrope', sans-serif;
    background: #f5f7fa;
    margin: 0;
}

/* Dashboard header */
.dashboard-header {
    text-align: center;
    padding: 2rem 1rem;
}

.dashboard-header h1 {
    font-weight: 700;
}

.dashboard-header h4 {
    color: #4b5563;
    margin-top: 0.5rem;
}

/* Grid layout */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1.5rem;
    padding: 0 1rem 2rem;
}

/* Cards */
.card-hover {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px;
    cursor: pointer;
}

.card-hover:hover {
    transform: scale(1.03);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

.icon-wrapper {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    margin-bottom: 10px;
}

.icon-wrapper i {
    font-size: 28px;
    color: white;
}

.card-title {
    font-weight: 500;
}

.card-extra {
    font-size: 1.2rem;
    font-weight: 600;
    margin-top: 5px;
}

/* Footer */
.custom-footer {
    padding: 1rem;
    text-align: center;
    font-size: 0.9rem;
    color: #6b7280;
    background: #f8f9fa;
}
/* Let main take remaining space */
main {
    flex: 1;
}

/* Responsive */
@media(max-width:768px){
    .dashboard-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width:480px){
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- Original nav -->
<?php include_once './nav.php'; ?>

<main>
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>Welcome, <?= htmlspecialchars($name); ?></h1>
        <h4>Office: <?= htmlspecialchars($office); ?></h4>
    </div>

    <!-- Dashboard Cards Grid -->
    <div class="dashboard-grid container-fluid">
        <?php
        $cards = [
            ['title'=>'Dispatch','icon'=>'bi-box-seam','link'=>'createreceipt.php','bg'=>'success'],
            ['title'=>'Deliveries','icon'=>'bi-truck','link'=>'report.php','bg'=>'secondary'],
[
  'title' => 'COD This Month',
  'icon'  => 'bi-cash-coin',
  'link'  => '#',
  'bg'    => 'info',
  'extra' => 'Rs '.number_format($totalCod),
],            ['title'=>'Customers','icon'=>'bi-people','link'=>'contacts.php','bg'=>'warning'],
            ['title'=>'Logout','icon'=>'bi-box-arrow-right','link'=>'logout.php','bg'=>'danger']
        ];
        ?>

        <?php foreach($cards as $card): ?>
        <a href="<?= $card['link'] ?>" class="text-decoration-none">
            <div class="card card-hover text-center text-white bg-<?= $card['bg'] ?> border-0 shadow h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="icon-wrapper">
                        <i class="bi <?= $card['icon'] ?>"></i>
                    </div>
                    <h6 class="card-title"><?= $card['title'] ?></h6>
                    <?php if(!empty($card['extra'])): ?>
                        <p class="card-extra"><?= $card['extra'] ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</main>

<!-- Footer -->
<footer class="custom-footer">
    &copy; <?= date('Y'); ?> Super Express Cargo — All rights reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
