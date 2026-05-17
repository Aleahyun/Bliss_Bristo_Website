<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Bliss Bistro - Leave a Review</title>
  <meta name="title" content="Bliss Bistro - Leave a Review">
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body id="top" class="reserve-page">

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
            <a href="Review.php" class="navbar-link hover-underline active">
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

  <section class="reservation">
    <div class="container flex-center">
      <div class="login-box">
        <form action="Review.php" method="POST">

          <h2 class="headline-1 text-center">Leave a Review</h2>
          <p class="form-text text-center">
            We value your feedback. Please fill out the form below to leave a review.
          </p>

          <div class="input-wrapper">
            <input type="text" name="name" placeholder="Your Name" autocomplete="off" class="input-field" required>
            <input type="text" name="phone" placeholder="Phone Number" autocomplete="off" class="input-field" required>
            <input type="email" name="email" placeholder="Your Email" autocomplete="off" class="input-field" required>
          </div>

          <textarea name="comment" placeholder="Your Comment" autocomplete="off" class="input-field" required></textarea>

          <button type="submit" class="btn btn-secondary">
            <span class="text text-1">Submit Review</span>
            <span class="text text-2" aria-hidden="true">Submit Review</span>
          </button>
        </form>
        
      </div>
    </div>
  </section>
  <script src="./js/script.js"></script>
      <script type="module"
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
      <script nomodule
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>


  <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = 'localhost';
    $user = 'root';
    $passwd = '';
    $database = 'blissbistro';
    $table_name = 'reviews';

    $connect = mysqli_connect($host, $user, $passwd, $database) or die("could not connect to database");

    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $comment = $_POST["comment"];

    $sql = "INSERT INTO $table_name (name, phone, email, comment) 
            VALUES ('$name', '$phone', '$email', '$comment')";

    if (!mysqli_query($connect, $sql)) {
        die('Error: ' . mysqli_error($connect));
    }

    echo '<script>alert("Thank you for your review!");</script>';

    mysqli_close($connect);
}
?>

</body>

</html>
