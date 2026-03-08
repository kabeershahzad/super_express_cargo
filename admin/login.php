<?php
include('config.php');

if (isset($_POST['login'])) {
    $username = $_POST['email'];
    $password = $_POST['password'];

    $s = "SELECT * FROM users WHERE email='$username' AND password='$password'";
    $result = mysqli_query($con, $s);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['userid'] = $row['userid'];
        $_SESSION['name']   = $row['name'];
        $_SESSION['city']   = $row['city'];
        $_SESSION['role']   = $row['role'];
        $_SESSION['office'] = $row['office'];

        header("Location: " . ($row['role'] == 1 ? "admin.php" : "index.php"));
        exit();
    } else {
        $error_message = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Super Express Cargo</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="./images/super-express-cargo.ico">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --bg:#f2f5f9;
    --card:#ffffff;
    --text:#111827;
    --muted:#6b7280;
    --accent:#1f3a5f;
}

body{
    font-family:'Manrope',sans-serif;
    background:var(--bg);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-shell{
    display:grid;
    grid-template-columns:1fr 1fr;
    width:900px;
    max-width:95%;
    background:var(--card);
    border-radius:20px;
    box-shadow:0 30px 60px rgba(0,0,0,.12);
    overflow:hidden;
}

.brand-side{
    background:linear-gradient(160deg,#1f3a5f,#0f1f36);
    color:white;
    padding:3rem;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;   /* ⭐ centers logo & text horizontally */
}

.brand-side h2{
    font-weight:700;
}

.brand-side p{
    color:rgba(255,255,255,.8);
    margin-top:1rem;
}

.form-side{
    padding:3rem;
}

.form-control{
    border-radius:10px;
    padding:.75rem 1rem;
}

.btn-primary{
    background:var(--accent);
    border:none;
    border-radius:10px;
    padding:.75rem;
    font-weight:600;
}

.btn-primary:hover{
    background:#162c4a;
}

.error-box{
    background:#fef2f2;
    border:1px solid #fecaca;
    color:#b91c1c;
    padding:10px;
    border-radius:8px;
    font-size:13px;
}

@media(max-width:768px){
    .login-shell{
        display:flex;
        flex-direction:column; /* stack brand + form vertically */
        align-items:center;
    }

    .brand-side{
        width:100%;
        padding:2rem 1.5rem; /* reduce padding for mobile */
        order:0;           /* brand appears first */
        border-radius:0;
        margin-bottom:1rem;
        background:linear-gradient(160deg,#1f3a5f,#0f1f36);
        text-align:center;
    }

    /* hide the <p> description on mobile */
    .brand-side p{
        display:none;
    }

    .form-side{
        width:100%;
        padding:1.5rem 1.5rem; /* reduce padding */
        border-radius:14px;
        box-shadow:0 10px 25px rgba(0,0,0,.12); /* slightly shorter shadow */
    }
    .form-side h4,p{
      text-align: center;
    }

}
</style>
</head>

<body>

<div class="login-shell">

   <div class="brand-side">

    <img src="./images/super-express-cargo.png" 
         alt="Super Express Cargo" 
         style="width:140px; margin-bottom:20px;">

    <h2>Super Express Cargo</h2>

    <p>
        Internal logistics & shipment management platform for authorized office staff.
    </p>

</div>

    <div class="form-side">

        <h4 class="mb-2 fw-bold">Office Login</h4>
        <p class="text-muted mb-4">Enter your credentials to continue</p>

        <?php if (!empty($error_message)): ?>
            <div class="error-box mb-3"><?= $error_message ?></div>
        <?php endif; ?>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="office@superexpress.com" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">
                Log In
            </button>

        </form>

    </div>
</div>

</body>
</html>
