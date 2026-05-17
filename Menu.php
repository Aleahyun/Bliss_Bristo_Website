<?php
$host = 'localhost';
$dbname = 'blissbistro';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all menu items
    $stmt = $pdo->query('SELECT * FROM menus');
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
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
  <link rel="shortcut icon" href="favicon.svg" type="image/svg+xml">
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
            <a href="Menu.php" class="navbar-link hover-underline active">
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
    <section class="section menu" aria-label="menu-label" id="menu">
        <div class="container">
            <h2 class="headline-1 section-title text-center">Delicious Menu</h2>
            <ul class="grid-list">
                <?php foreach ($menus as $menu): ?>
                    <li>
                        <div class="menu-card hover:card">
                            <figure class="card-banner img-holder" style="--width: 100; --height: 100; ==loading=lazy;">
                            <img src="data:image/jpeg;base64,<?= base64_encode($menu['photo']) ?>" alt="Menu Photo" style="max-width: 100px;">
                            </figure>
                            <div>
                                <div class="title-wrapper">
                                    <h3 class="title-3">
                                        <a href="#" class="card-title"><?= htmlspecialchars($menu['name']) ?></a>
                                    </h3>
                                    <span class="span title-2">$<?= htmlspecialchars($menu['price']) ?></span>
                                </div>
                                <p class="card-text label-1">
                                    <!-- Description can be added here if available in the database -->
                                  <?= htmlspecialchars($menu['text']) ?> 
                                </p>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="menu-text text-center">During winter daily from <span class="span">7:00 pm</span> to <span class="span">9:00 pm</span></p>
            <img src="./images/shape-5.png" width="921" height="1036" loading="lazy" alt="shape" class="shape shape-2 move-anim">
            <img src="./images/shape-6.png" width="343" height="345" loading="lazy" alt="shape" class="shape shape-3 move-anim">
        </div>
    </section>
    <script src="./js/script.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
