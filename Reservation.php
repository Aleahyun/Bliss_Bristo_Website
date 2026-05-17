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
            <a href="Reservation.php" class="navbar-link hover-underline active">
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

  <section class="reservation">
    <div class="container flex-center">
      <div class="form reservation-form bg-black-10">
        <form action="" class="form-left" method="POST">

          <h2 class="headline-1 text-center">Online Reservation</h2>
          <p class="form-text text-center">
            Booking request <a href="tel:+95 9977882005" class="link">+95 9977882005</a> or fill out the order form.
             Call us via phone to cancle bookings.
          </p>

          <div class="input-wrapper">
            <input type="text" name="name" placeholder="Your Name" autocomplete="off" class="input-field" required>
            <input type="text" name="phone" placeholder="Phone Number" autocomplete="off" class="input-field" required>
          </div>

          <div class="input-wrapper">
            <div class="icon-wrapper">
              <ion-icon name="person-outline" aria-hidden="true"></ion-icon>
              <select name="person" class="input-field" required>
                <option value="1-person">1 Person</option>
                <option value="2-person">2 Person</option>
                <option value="3-person">3 Person</option>
                <option value="4-person">4 Person</option>
                <option value="5-person">5 Person</option>
                <option value="6-person">6 Person</option>
                <option value="7-person">7 Person</option>
              </select>
              <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
            </div>

            <div class="icon-wrapper">
              <ion-icon name="calendar-clear-outline" aria-hidden="true"></ion-icon>
              <input type="date" name="date" class="input-field" required>
              <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
            </div>

            <div class="icon-wrapper">
              <ion-icon name="time-outline" aria-hidden="true"></ion-icon>
              <select name="time" class="input-field" required>
                <option value="09:00am">09 : 00 am</option>
                <option value="010:00am">10 : 00 am</option>
                <option value="011:00am">11 : 00 am</option>
                <option value="012:00am">12 : 00 am</option>
                <option value="01:00pm">01 : 00 pm</option>
                <option value="02:00pm">02 : 00 pm</option>
                <option value="03:00pm">03 : 00 pm</option>
                <option value="04:00pm">04 : 00 pm</option>
                <option value="05:00pm">05 : 00 pm</option>
                <option value="06:00pm">06 : 00 pm</option>
                <option value="07:00pm">07 : 00 pm</option>
                <option value="08:00pm">08 : 00 pm</option>
                <option value="09:00pm">09 : 00 pm</option>
              </select>
              <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
            </div>
          </div>

          <textarea name="message" placeholder="Message" autocomplete="off" class="input-field"></textarea>

          <button type="submit" class="btn btn-secondary">
            <span class="text text-1">Book A Table</span>
            <span class="text text-2" aria-hidden="true">Book A Table</span>
          </button>

        </form>

        <div class="form-right text-center" style="background-image: url('./images/form-pattern.png')">
          <h2 class="headline-1 text-center">Contact Us</h2>
          <p class="contact-label">Booking Request</p>
          <a href="tel:+95 9977882005" class="body-1 contact-number hover-underline">+95 9977882005</a>
          <div class="separator"></div>
          <p class="contact-label">Location</p>
          <address class="body-4">
            Bogyoke st, Kyauktada, <br>
            Yangon, Myanmar
          </address>
          <p class="contact-label">Lunch Time</p>
          <p class="body-4">
            Monday to Sunday <br>
            11.00 am - 2.30pm
          </p>
          <p class="contact-label">Dinner Time</p>
          <p class="body-4">
            Monday to Sunday <br>
            05.00 pm - 10.00pm
          </p>
        </div>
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
    $table_name = 'reservation';

    $connect = mysqli_connect($host, $user, $passwd, $database) or die("could not connect to database");

    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $person = $_POST["person"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $message = $_POST["message"];

    $sql = "INSERT INTO $table_name (name, phone, person, date, time, message) 
            VALUES ('$name', '$phone', '$person', '$date', '$time', '$message')";

    if (!mysqli_query($connect, $sql)) {
        die('Error: ' . mysqli_error($connect));
    }

    echo '<script>alert("Reserved successfully");</script>';

    mysqli_close($connect);
}
?>

</body>

</html>
