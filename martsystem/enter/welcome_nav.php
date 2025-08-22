<?php
$loggedin = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true;

echo '
<style>
  .navbar-royal {
    background: #000;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  }

  .navbar-royal .navbar-brand {
    font-weight: bold;
    font-size: 1.8rem;
    color: gold !important;
    text-shadow: 1px 1px 4px #000;
    margin-right: 40px;
  }

  .navbar-royal .nav-link {
    color: white !important;
    transition: all 0.3s ease-in-out;
    margin: 0 10px;
  }


  .navbar-royal .nav-link:hover {
    color: #0eff00 !important;
    transform: scaleX(1) translateY(0);
    opacity: 1;
  }

  .navbar-royal .nav-link.active {
    color: #0eff00 !important;
    font-weight: bold;
    
  }
  .navbar-royal .nav-item {
    position: relative;
  }
  .navbar-royal .nav-item::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    background-color: #0eff00;
    left: 50%;
    bottom: -5px;
    transition: width 0.3s ease, left 0.3s ease;
    }
  // .navbar-royal .nav-item:hover::after {
  //   width: 100%;
  //   left: 0;
  // }
  // .navbar-royal .nav-item.active::after {
  //   width: 100%;
  //   left: 0;
  // }
  .navbar-royal .nav-item:hover {
    color: #0eff00 !important;
  }

  .navbar-royal .nav-item:hover::after {
    width: 100%;
    left: 0;
  }
  .navbar-royal .nav-item i {
    font-size: 1.2rem;
    transition: color 0.3s ease-in-out;
  }
  .navbar-royal .nav-item .bi {
    transition: transform 0.2s ease-in-out;
  }

  .navbar-royal .nav-item:hover .bi {
    transform: scale(1.2);
    color: gold !important;
  }

  .navbar-royal .form-control {
    border-radius: 20px;
  }

  .navbar-royal .btn-outline-success {
    border-color: gold;
    color: white;
  }

  .navbar-royal .btn-outline-success:hover {
    background-color:rgb(196, 108, 7);
    color: #4b0082;
  }

  .username-display {
    font-weight: 500;
    color: white;
    margin-right: 10px;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-royal">
  <div class="container-fluid">
    <!-- Left: Brand -->
    <a class="navbar-brand" href="/martsystem/welcome.php">👑 The Royal Mart</a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Center: Nav Links -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="/martsystem/welcome.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/martsystem/enter/store.php">Store</a></li>
        <li class="nav-item"><a class="nav-link" href="/martsystem/enter/cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="/martsystem/enter/orders.php">Orders</a></li>
        <li class="nav-item"><a class="nav-link" href="/martsystem/enter/rating.php">Ratings & Reviews</a></li>
        <li class="nav-item"><a class="nav-link" href="/martsystem/enter/contactus.php">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="/martsystem/enter/aboutus.php">About</a></li>
      </ul>

      <!-- Right: Search, Username, Logout -->
      <ul class="navbar-nav mb-2 mb-lg-0 align-items-center">
';

if (!$loggedin) {
  echo '
        <li class="nav-item"><a class="nav-link" href="/martsystem/login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="/martsystem/signup.php">Signup</a></li>
  ';
}

if ($loggedin) {
  echo '
        <li class="nav-item me-2">
          <form class="d-flex" role="search">
            <input class="form-control form-control-sm me-2" type="search" placeholder="Search" aria-label="Search"/>
            <button class="btn btn-outline-success btn-sm" type="submit"><i class="bi bi-search"></i></button>
          </form>
        </li>
        <li class="nav-item username-display">
          <i class="bi bi-person-circle"></i> ' . htmlspecialchars($_SESSION['username']) . '
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/martsystem/logout.php" title="Logout">
            <i class="bi bi-box-arrow-right text-white fs-4"></i>
          </a>
        </li>
  ';
}

echo '
      </ul>
    </div>
  </div>
</nav>';
?>
