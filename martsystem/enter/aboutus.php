<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true) {
    header("location: login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome --<?php echo $_SESSION['username']; ?>--</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body>
  <?php require 'welcome_nav.php'; ?>
   <div class="container">
        <h1>About Us</h1>
        <p>Learn more about our mission and values.</p>
    </div>
    <div class="container my-3">
        <div class="alert alert-info" role="alert">
            <h4 class="alert-heading">About Mart System</h4>
            <p>Mart System is dedicated to providing top-notch security solutions for your digital needs. Our team of experts works tirelessly to ensure your data is safe and secure.</p>
            <hr>
            <p class="mb-0">For more information, feel free to contact us.</p>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5>Our Mission</h5>
                <p>To deliver innovative security solutions that protect our clients' digital assets.</p>
            </div>
            <div class="col-md-6">
                <h5>Our Values</h5>
                <p>Integrity, Excellence, and Customer Focus are at the core of everything we do.</p>
            </div>
        </div>
    </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>
