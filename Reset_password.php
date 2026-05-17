<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (isset($_GET['email'])) {
  $email = $_GET['email'];
} else {
  // Email not provided, redirect to forgot_password.php
  header("Location: forgot_password.php");
  exit();
}

if (isset($_POST['submit'])) {
  if (!empty($_POST['password']) && !empty($_POST['confirm_password'])) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password == $confirm_password) {
      $con = mysqli_connect('localhost', 'root', '', 'blissbistro');
      $update_query = mysqli_query($con, "UPDATE admins SET password='$password', confirm_password='$confirm_password' WHERE email='$email'");

      if ($update_query) {
        echo '<script>alert("Your password has been successfully reset."); window.location.href="Login.php";</script>';
        exit();
      } else {
        echo '<script>alert("An error occurred. Please try again.");</script>';
      }

      mysqli_close($con);
    } else {
      header("Location: reset_password.php?email=" . urlencode($email) . "&error=PasswordMismatch");
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bliss Bistro - Amazing & Delicious Food</title>
  <meta name="title" content="Bliss Bistro - Amazing & Delicious Food">
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="preload" as="image" href="./images/hero-slider-1.jpg">
  <link rel="preload" as="image" href="./images/hero-slider-2.jpg">
  <link rel="preload" as="image" href="./images/hero-slider-3.jpg">
</head>

<body id="top">
  <div class="topbar">
    <div class="container">
      <address class="topbar-item">
        <div class="icon">
          <ion-icon name="location-outline" aria-hidden="true"></ion-icon>
        </div>
        <span class="span">
          Bogyoke st, Kyauktada, Yangon, Myanmar
        </span>
      </address>
      <div class="separator"></div>
      <div class="topbar-item item-2">
        <div class="icon">
          <ion-icon name="time-outline" aria-hidden="true"></ion-icon>
        </div>
        <span class="span">Daily : 8.00 am to 10.00 pm</span>
      </div>
      <a href="tel:+95 9977882005" class="topbar-item link">
        <div class="icon">
          <ion-icon name="call-outline" aria-hidden="true"></ion-icon>
        </div>
        <span class="span">+95 9977882005</span>
      </a>
      <div class="separator"></div>
      <a href="mailto:blissbistro@gmail.com" class="topbar-item link">
        <div class="icon">
          <ion-icon name="mail-outline" aria-hidden="true"></ion-icon>
        </div>
        <span class="span">blissbistro@gmail.com</span>
      </a>
    </div>
  </div>
  <header class="header" data-header>
    <div class="container">
      <a href="Home.html" class="logo">
        <img src="favicon.svg" width="60" height="50" alt="Bliss Bistro">
      </a>
      <div class="logo">
        <h1>Bliss Bistro</h1>
      </div>
      <nav class="navbar" data-navbar>
        <button class="close-btn" aria-label="close menu" data-nav-toggler>
          <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
        </button>
        <ul class="navbar-list">
          <li class="navbar-item">
            <a href="Home.html" class="navbar-link hover-underline">
              <div class="separator"></div>
              <span class="span">Home</span>
            </a>
          </li>
          <li class="navbar-item">
            <a href="Menu.php" class="navbar-link hover-underline">
              <div class="separator"></div>
              <span class="span">Menus</span>
            </a>
          </li>
          <li class="navbar-item">
            <a href="About.html" class="navbar-link hover-underline">
              <div class="separator"></div>
              <span class="span">About Us</span>
            </a>
          </li>
          <li class="navbar-item">
            <a href="Reservation.php" class="navbar-link hover-underline">
              <div class="separator"></div>
              <span class="span">Reservation</span>
            </a>
          </li>
          <li class="navbar-item">
            <a href="Review.php" class="navbar-link hover-underline">
              <div class="separator"></div>
              <span class="span">Review</span>
            </a>
          </li>
        </ul>
        <div class="text-center">
          <p class="headline-1 navbar-title">Visit Us</p>
          <address class="body-4">
            Bogyoke St, Kyauktada <br>
            Yangon, Myanmar
          </address>
          <p class="body-4 navbar-text">Open: 9.30 am - 2.30pm</p>
          <a href="mailto:blissbistro@gmail.com" class="body-4 sidebar-link">blissbistro@gmail.com</a>
          <div class="separator"></div>
          <p class="contact-label">Booking Request</p>
          <a href="tel:+95 9977882005" class="body-1 contact-number hover-underline">
            +95 9977882005
          </a>
        </div>
      </nav>
      <a href="Login.php" class="btn btn-secondary">
        <span class="text text-1">Log In</span>
        <span class="text text-2" aria-hidden="true">Log In</span>
      </a>
      <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
        <span class="line line-1"></span>
        <span class="line line-2"></span>
        <span class="line line-3"></span>
      </button>
      <div class="overlay" data-nav-toggler data-overlay></div>
    </div>
  </header>

  <body class="login-page">
    <div class="login-container">
      <div class="login-box">
        <div class="login-header">
          <header>Reset Password</header>
        </div>
        <form action="reset_password.php?email=<?php echo htmlspecialchars($email); ?>" method="post">
          <div class="input-box">
            <input type="password" class="input-field" name="password" placeholder="New Password" required>
            <input type="password" class="input-field" name="confirm_password" placeholder="Confirm New Password"
              required>
          </div>
          <div class="input-submit">
            <button type="submit" class="submit-btn" name="submit">Reset Password</button>
          </div>
          <?php
            if (isset($_GET['error']) && $_GET['error'] == 'PasswordMismatch') {
              echo "<p style='color:red; text-align:center;'>Passwords do not match. Please try again.</p>";
            }
          ?>
        </form>
      </div>
    </div>
    <script src="./js/script.js"></script>
  </body>

</html>