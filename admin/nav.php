<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>nav</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="icon" type="image/x-icon" href="./images/super-express-cargo.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <link
    href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Quicksand:wght@300..700&family=Raleway:ital,wght@0,100..900;1,100..900&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap"
    rel="stylesheet">

  <style>
    body {
      padding-top: 80px;
      font-family: 'Roboto', sans-serif;
    }
    html{
          font-size: 14px; /* instead of 16px default */

    }

    .navbar {
      background: linear-gradient(to right, #121212, #1e1e1e);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
      transition: background 0.3s ease, box-shadow 0.3s ease;
    }

    .navbar.scrolled {
      background-color: rgba(18, 18, 18, 0.95) !important;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand {
      font-family: 'Raleway', sans-serif;
      font-size: 1.4rem;
      font-weight: 700;
      color: #ffffff;
      transition: color 0.3s ease;
    }

    .navbar-brand img {
      transition: transform 0.3s ease;
    }

    .navbar-brand:hover img {
      transform: rotate(10deg) scale(1.15);
    }

    .nav-link {
      font-weight: 700;
      color: #e0e0e0 !important;
      transition: all 0.3s ease;
    }

    .nav-hover:hover {
      background-color: rgba(255, 255, 255, 0.05);
      transform: translateY(-2px);
      color: #ffffff !important;
      box-shadow: 0 2px 10px rgba(255, 255, 255, 0.1);
    }

    .nav-link.text-danger {
      color: #ff4d4d !important;
      font-weight: 600;
    }

    .nav-link.text-danger:hover {
      color: #fff !important;
      background-color: #ff4d4d;
      box-shadow: 0 0 10px rgba(255, 77, 77, 0.6);
    }

    .navbar-toggler {
      border: none;
      outline: none;
    }

    .brand-text {
      font-family: "Raleway", sans-serif;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-3">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
        <img src="./images/super-express-cargo.ico" alt="Logo" width="32" height="32">
        <span class="brand-text">Super Express</span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav gap-2">
          
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded nav-hover" href="./createreceipt.php">
              <i class="bi bi-box-seam me-2"></i> Dispatch
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded nav-hover" href="./report.php">
              <i class="bi bi-truck me-2"></i> Delivery
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded nav-hover" href="./contacts.php">
              <i class="bi bi-people me-2"></i> Customers
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded nav-hover text-danger fw-semibold" href="logout.php">
              <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>

    // Scroll effect
    window.addEventListener('scroll', function () {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Close navbar collapse when any link is clicked (on mobile)
    
  </script>
</body>

</html>