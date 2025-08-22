<?php
$showAlert = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'partials/_dbconnect.php';

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];

    if (strlen($password) < 8) {
        $showError = "Password must be at least 8 characters long.";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $showError = "Password must contain at least one uppercase letter.";
    } elseif (!preg_match('/[a-z]/', $password)) {
        $showError = "Password must contain at least one lowercase letter.";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $showError = "Password must contain at least one number.";
    } elseif (!preg_match('/[!@#$%^&*(),.?\":{}|<>]/', $password)) {
        $showError = "Password must contain at least one special character.";
    } elseif (preg_match('/\s/', $password)) {
        $showError = "Password must not contain spaces.";
    } elseif ($password !== $cpassword) {
        $showError = "Passwords do not match.";
    } else {
        $sql = "SELECT * FROM `signup` WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $showError = "Username already exists!";
        } else {
            $sql = "SELECT * FROM `signup` WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                $showError = "Email already exists!";
            } else {
                $sql = "INSERT INTO `signup` (`username`, `email`, `password`, `dt`) 
                        VALUES ('$username', '$email', '$password', current_timestamp())";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $showAlert = true;
                } else {
                    $showError = "Something went wrong. Please try again.";
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Signup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      overflow: hidden;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    #particles-js {
      position: fixed;
      width: 100%;
      height: 100%;
      background: linear-gradient(to right, #2c5364, #203a43, #0f2027);
      z-index: -1;
    }

    .form-container {
      backdrop-filter: blur(12px);
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      padding: 2rem;
      max-width: 500px;
      margin: 80px auto;
      color: #fff;
      animation: fadeIn 1s ease-in-out;
    }

    .form-control::placeholder {
      color: #ccc;
    }

    .form-text {
      color: #ccc;
    }

    .btn-primary {
      background: #0dcaf0;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: #0aa6c4;
      transform: scale(1.05);
    }

    .alert {
      max-width: 500px;
      margin: 20px auto;
      backdrop-filter: blur(5px);
    }

    .password-wrapper {
      position: relative;
    }

    .password-wrapper input {
      padding-right: 40px;
    }

    .password-wrapper .toggle-eye {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #ccc;
      cursor: pointer;
      z-index: 2;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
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
  <div id="particles-js"></div>
  <?php require 'partials/_nav.php' ?>

  <?php if ($showAlert): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong>Success!</strong> Your account has been created. <a href="/martsystem/login.php">Login now</a>.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($showError): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Error:</strong> <?= htmlspecialchars($showError) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="form-container">
    <h1 class="text-center mb-4">Signup to Our Website</h1>
    <form action="/martsystem/signup.php" method="post">
      <div class="mb-3">
        <input type="text" maxlength="11" class="form-control" name="username" placeholder="Enter your username" required>
      </div>
      <div class="mb-3">
        <input type="email" class="form-control" name="email" required placeholder="Enter your email">
      </div>

      <div class="mb-3 password-wrapper">
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
        <i class="bi bi-eye-slash toggle-eye" onclick="togglePassword('password', this)"></i>
      </div>
      <div class="mb-3 password-wrapper">
        <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm your password" required>
        <i class="bi bi-eye-slash toggle-eye" onclick="togglePassword('cpassword', this)"></i>
      </div>

      <small class="form-text">Passwords must match and meet security criteria.</small>
      <div class="d-grid gap-2 mt-3">
        <button type="submit" class="btn btn-primary">Signup</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </div>
    </form>
    <p class="mt-3 text-center">Already have an account? <a href="/martsystem/login.php">Login here</a></p>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
  <script>
    function togglePassword(id, icon) {
      const field = document.getElementById(id);
      const iconClass = icon.classList;
      if (field.type === "password") {
        field.type = "text";
        iconClass.remove("bi-eye-slash");
        iconClass.add("bi-eye");
      } else {
        field.type = "password";
        iconClass.remove("bi-eye");
        iconClass.add("bi-eye-slash");
      }
    }

    // Initialize particles.js
    particlesJS('particles-js', {
      particles: {
        number: { value: 80, density: { enable: true, value_area: 800 }},
        color: { value: "#ffffff" },
        shape: { type: "circle" },
        opacity: { value: 0.5 },
        size: { value: 3 },
        line_linked: {
          enable: true,
          distance: 150,
          color: "#ffffff",
          opacity: 0.4,
          width: 1
        },
        move: {
          enable: true,
          speed: 6,
          direction: "none",
          out_mode: "out"
        }
      },
      interactivity: {
        detect_on: "canvas",
        events: {
          onhover: { enable: true, mode: "repulse" },
          onclick: { enable: true, mode: "push" },
        },
        modes: {
          repulse: { distance: 100 },
          push: { particles_nb: 4 }
        }
      },
      retina_detect: true
    });
  </script>
</body>
</html>
