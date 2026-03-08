<?php
include './admin/config.php';
$hasResult = false;
$cnNumber = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['cnNumber'])) {
    $cnNumber = htmlspecialchars(trim($_POST['cnNumber']));
    $stmt = $con->prepare("SELECT date, status, shipper_name, consignee_name FROM shipments WHERE receipt_no = ?");
    $stmt->bind_param("s", $cnNumber);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $hasResult = true;
        $stmt->bind_result($date, $status, $shipperName, $consigneeName);
        $stmt->fetch();
    }
    $stmt->close();
}
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Super Express Cargo</title>
  <meta name="keywords" content="cargo tracking, courier services Pakistan, shipment tracking, parcel delivery, Super Express Cargo" />
<meta property="og:title" content="TSuper Express Cargo" />
<meta property="og:description" content="Fast, reliable, and real-time shipment tracking with Super Express Cargo in Pakistan." />
<meta property="og:image" content="https://superexpresscargo.com/admin/images/super-express-cargo.png" />

<!-- Animate on Scroll Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <meta name="description" content="Track your shipment in real-time with Super Express Cargo. Safe, fast, and trusted courier services across Pakistan and internationally." />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="icon" href="./admin/images/super-express-cargo.ico" />
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2626132194400732" crossorigin="anonymous"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
    }
    .navbar-brand img {
      height: 40px;
      margin-right: 10px;
    }
    .hero {
      position: relative;
      height: 60vh;
      background: url('./superexpress.jpg') no-repeat center center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }
    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(4px);
    }
    .hero-content {
      position: relative;
      text-align: center;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.7);
    }
    .hero p {
      font-size: 1.2rem;
      text-shadow: 0 1px 8px rgba(0, 0, 0, 0.6);
    }
    .section {
      padding: 60px 20px;
      max-width: 900px;
      margin: auto;
    }
    .service-item, .blog-post {
      padding: 15px;
      margin-bottom: 15px;
      border-left: 4px solid #007bff;
      background: #fff;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    .adsense-block {
      text-align: center;
      margin: 40px 0;
    }
    .footer {
      background: #343a40;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .section h2 {
  font-weight: bold;
  margin-bottom: 30px;
  color: #007bff;
}
.service-item:hover, .blog-post:hover {
  background-color: #f0f8ff;
  transition: all 0.3s ease;
  transform: translateY(-3px);
}
input:focus, button:focus {
  outline: none;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
  </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="./admin/images/super-express-cargo.png" alt="Super Express Logo" />
      <span class="ms-2 fw-bold">Super Express Cargo</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="/" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="#about" class="nav-link">About</a></li>
        <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
        <li class="nav-item"><a href="#blog" class="nav-link">Blog</a></li>
        <li class="nav-item"><a href="#courier-info" class="nav-link">Why Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div class="hero-content">
    <h1>Track Your Shipment</h1>
    <p>Fast, secure and real-time cargo tracking from anywhere in the world</p>
  </div>
</section>

<!-- About -->
<section id="about" class="section">
  <h2>About Super Express</h2>
  <p>Established in 2005, Super Express is a trusted name in domestic and international courier and cargo logistics. We offer door-to-door services, secure parcel handling, and real-time tracking to ensure complete transparency and peace of mind.</p>
</section>

<!-- Services -->
<section id="services" class="section bg-white">
  <h2>What We Offer</h2>
  <div class="service-item"><i class="bi bi-box-seam"></i> Same-day Courier within Pakistan</div>
  <div class="service-item"><i class="bi bi-globe2"></i> International Cargo Shipping</div>
  <div class="service-item"><i class="bi bi-truck"></i> Business-to-Business Logistics</div>
  <div class="service-item"><i class="bi bi-chat-dots"></i> Real-Time Notifications</div>
</section>

<!-- Google Ad -->
<div class="adsense-block">
  <ins class="adsbygoogle"
       style="display:block"
       data-ad-client="ca-pub-2626132194400732"
       data-ad-slot="7927094422"
       data-ad-format="auto"
       data-full-width-responsive="true"></ins>
  <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
</div>

<!-- Tracking Form -->
<section class="section text-center" data-aos="fade-up">
  <h2>Track Now</h2>
  <form method="post" class="my-4">
    <div class="input-group w-75 mx-auto">
      <input type="text" name="cnNumber" placeholder="Enter Receipt Number" class="form-control" required />
      <button class="btn btn-primary" type="submit">Track</button>
    </div>
  </form>

  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
    <?php if ($hasResult): ?>
      <?php $statusClass = ($status === 'DISPATCHED') ? 'text-warning' : (($status === 'DELIVERED') ? 'text-success' : 'text-muted'); ?>
      <table class="table table-bordered w-75 mx-auto">
        <tr><th>Receipt No</th><td><?= $cnNumber ?></td></tr>
        <tr><th>Date</th><td><?= htmlspecialchars(date('d-m-Y', strtotime($date))) ?></td></tr>
        <tr><th>Status</th><td class="<?= $statusClass ?>"><?= htmlspecialchars($status) ?></td></tr>
        <tr><th>Shipper</th><td><?= htmlspecialchars($shipperName) ?></td></tr>
        <tr><th>Consignee</th><td><?= htmlspecialchars($consigneeName) ?></td></tr>
      </table>
    <?php else: ?>
      <div class="alert alert-danger w-75 mx-auto">No record found for CN: <strong><?= $cnNumber ?></strong></div>
    <?php endif; ?>
  <?php endif; ?>

</section>
<section class="section bg-light" id="converter" data-aos="fade-left">
<div class="section" id="calculator">
  <h2>Volumetric Weight Calculator</h2>
  <p>Enter box dimensions in centimeters to calculate chargeable air shipment weight.</p>
  <div class="row mb-3">
    <div class="col"><input type="number" id="length" class="form-control" placeholder="Length (cm)" /></div>
    <div class="col"><input type="number" id="width" class="form-control" placeholder="Width (cm)" /></div>
    <div class="col"><input type="number" id="height" class="form-control" placeholder="Height (cm)" /></div>
  </div>
  <button class="btn btn-primary" onclick="calculateVolumetricWeight()">Calculate</button>
  <div id="result" class="mt-3"></div>
</div>
</section>
<!-- Blog -->
<section id="blog" class="section" data-aos="fade-right">
  <h2>Read Our Blog</h2>
  <div class="blog-post"><i class="bi bi-journal-text"></i> <a href="blog1.html">How to Securely Pack Your Shipment</a></div>
  <div class="blog-post"><i class="bi bi-broadcast"></i> <a href="blog2.html">Real-Time Tracking: How It Works</a></div>
</section>

<!-- Bottom Ad -->
<div class="adsense-block">
  <ins class="adsbygoogle"
       style="display:block"
       data-ad-client="ca-pub-2626132194400732"
       data-ad-slot="7927094422"
       data-ad-format="auto"
       data-full-width-responsive="true"></ins>
  <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
</div>
<section class="section bg-white" id="courier-info">
  <h2>Why Choose Super Express for Cargo and Courier?</h2>
  <div class="row">
    <div class="col-md-6" data-aos="fade-right">
      <h5>✔️ Real-Time Tracking</h5>
      <p>Track parcels anytime with our updated tracking system. Whether it's a document or heavy freight, stay informed.</p>
    </div>
    <div class="col-md-6" data-aos="fade-left">
      <h5>✔️ Affordable & Reliable</h5>
      <p>Competitive rates, guaranteed delivery, and cash-on-delivery options to support businesses and individuals.</p>
    </div>
  </div>
  <div class="row mt-3">
    <div class="col-md-6" data-aos="fade-up">
      <h5>✔️ Domestic & International Reach</h5>
      <p>We deliver across Pakistan and ship worldwide with trusted global partners.</p>
    </div>
    <div class="col-md-6" data-aos="fade-up">
      <h5>✔️ Trusted Since 2005</h5>
      <p>With 15+ years in logistics, we’ve built a reputation for on-time and secure cargo delivery.</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer mt-5 text-white">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-3">
        <h5>Super Express Cargo</h5>
        <p>G‑56, Deans Market, Tariq Road, Karachi</p>
        <p><i class="bi bi-telephone-fill"></i> 0321‑9285851</p>
        <p><i class="bi bi-phone"></i> 0321‑8756687</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="/" class="text-white text-decoration-none">Home</a></li>
          <li><a href="#services" class="text-white text-decoration-none">Services</a></li>
          <li><a href="#blog" class="text-white text-decoration-none">Blog</a></li>
          <li><a href="#converter" class="text-white text-decoration-none">Volumetric Calculator</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Follow Us</h5>
        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
        <a href="#" class="text-white"><i class="bi bi-envelope-fill"></i></a>
        <p class="mt-3">&copy; <?= date('Y') ?> Super Express Cargo. All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
   function calculateVolumetricWeight() {
    const length = parseFloat(document.getElementById('length').value);
    const width = parseFloat(document.getElementById('width').value);
    const height = parseFloat(document.getElementById('height').value);

    if (!length || !width || !height) {
      alert('Please enter all dimensions.');
      return;
    }

    const volume = (length * width * height) / 5000;
    document.getElementById('result').innerHTML =
      'Volumetric Weight: <strong>' + volume.toFixed(2) + ' kg</strong>';
  }
</script>
<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>
