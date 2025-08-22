<?php
$login = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  include 'partials/_dbconnect.php';
  $username = $_POST["username"];
  $password = $_POST["password"];
  $sql = "SELECT * FROM `signup` WHERE username='$username' AND password='$password'";
  $result = mysqli_query($conn, $sql);
  $num = mysqli_num_rows($result);
  if ($num == 1) {
    $login = true;
    session_start();
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    header("location: welcome.php");
    exit();
  } else {
    $showError = "Invalid Credentials";
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      background: transparent;
      color: white;
      overflow: hidden;
      position: relative;
    }

    .starfield {
      position: fixed;
      inset: 0;
      background: radial-gradient(ellipse at bottom, #1b2735 0%, #090a0f 100%);
      overflow: hidden;
      z-index: -2;
    }

    .star {
      position: absolute;
      background: white;
      border-radius: 50%;
      opacity: 0.8;
      animation: twinkle 2s infinite alternate, moveStar 5s infinite alternate ease-in-out;
      filter: drop-shadow(0 0 1.5px #fff);
    }

    @keyframes twinkle {
      0% { opacity: 0.4; }
      100% { opacity: 1; }
    }

    @keyframes moveStar {
      0% { transform: translateY(0) translateX(0); }
      100% { transform: translateY(-20px) translateX(10px); }
    }

    <?php
    for ($i = 1; $i <= 60; $i++) {
      $left = rand(0, 100);
      $top = rand(0, 100);
      $size = rand(1, 3);
      $duration = rand(3, 6);
      $delay = rand(0, 10);
      echo ".star:nth-child($i) {
        width: {$size}px;
        height: {$size}px;
        left: {$left}vw;
        top: {$top}vh;
        animation-delay: -{$delay}s;
        animation-duration: {$duration}s, {$duration}s;
      }\n";
    }
    ?>

    .form-container {
      position: relative;
      backdrop-filter: blur(10px);
      background: rgba(0, 0, 0, 0.4);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
      border-radius: 20px;
      padding: 2rem;
      max-width: 450px;
      margin: 80px auto;
      z-index: 5;
      animation: fadeIn 0.9s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .shooting-star {
      position: absolute;
      width: 150px;
      height: 2px;
      background: linear-gradient(-45deg, white, rgba(255,255,255,0));
      opacity: 0.8;
      transform: rotate(45deg);
      animation: shoot 5s linear infinite;
    }

    @keyframes shoot {
      0% {
        top: -10%;
        left: -20%;
        opacity: 1;
      }
      70% {
        opacity: 0.8;
      }
      100% {
        top: 120%;
        left: 120%;
        opacity: 0;
      }
    }

    .form-control::placeholder { color: #ddd; }

    .btn-primary {
      background-color: #0dcaf0;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #0aa6c4;
      transform: scale(1.05);
    }

    .alert {
      max-width: 450px;
      margin: 20px auto;
      backdrop-filter: blur(4px);
      z-index: 5;
      position: relative;
    }

    a {
      color: #0dcaf0;
    }

    a:hover {
      color: #0aa6c4;
      text-decoration: underline;
    }

    .password-wrapper {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      cursor: pointer;
      color: #ccc;
    }

    @media (max-width: 576px) {
      .form-container {
        margin: 20px;
        padding: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <div class="starfield">
    <?php for ($i = 1; $i <= 60; $i++): ?>
      <div class="star"></div>
    <?php endfor; ?>

    <?php for ($i = 0; $i < 3; $i++): ?>
      <div class="shooting-star" style="animation-delay: <?= $i * 3 ?>s;"></div>
    <?php endfor; ?>
  </div>

  <?php require 'partials/_nav.php' ?>

  <?php if ($login): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong>Success!</strong> You are logged in.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($showError): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Error!</strong> <?= htmlspecialchars($showError) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="form-container">
    <h1 class="text-center mb-4">Login to Our Website</h1>
    <form action="/martsystem/login.php" method="post">
      <div class="mb-3">
        <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required />
      </div>
      <div class="mb-3 password-wrapper">
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required />
        <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
    </form>
    <p class="mt-3 text-center">Don't have an account? <a href="/martsystem/signup.php">Sign up</a></p>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      this.classList.toggle('bi-eye');
      this.classList.toggle('bi-eye-slash');
    });
  </script>
</body>
</html>
