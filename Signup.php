<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Signup</title>
    <link rel="shortcut icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="styles.css">
    <script>
    function confirmLogout() {
            return confirm('Are you sure you want to log out?');
        }
   
    </script>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <img src="favicon.svg" alt="Bliss Bistro Logo">
            <h2>Bliss Bistro</h2>
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="menu_management.php">Menu Management</a></li>
                <li><a href="reservations_management.php">Reservation Management</a></li>
                <li><a href="reviews_management.php">Review Management</a></li>
                <li><a href="Signup.php">Sign up</a></li>

            </ul>
        </nav>
        <button class="logout-button" onclick="if (confirmLogout()) { window.location.href='logout.php'; }">Logout</button>
    </div>

<body class="login-page">

  <div class="login-container">
    <div class="login-box">
      <div class="login-header">
        <header>Sign Up</header>
      </div>
      <form action="Signup.php" method="post">
        <div class="input-box">
          <input type="text" class="input-field" name="aname" placeholder="Name" autocomplete="off" required>
        </div>
        <div class="input-box">
          <input type="email" class="input-field" name="email" placeholder="Email" autocomplete="off" required>
        </div>
        <div class="input-box">
          <input type="password" class="input-field" name="password" placeholder="Password" autocomplete="off" required>
        </div>
        <div class="input-box">
          <input type="password" class="input-field" name="confirm_password" placeholder="Confirm Password" autocomplete="off" required>
        </div>
        <div class="input-box">
          <input type="text" class="input-field" name="phone" placeholder="Phone" autocomplete="off" required>
        </div>
        <div class="input-box">
          <input type="text" class="input-field" name="address" placeholder="Address" autocomplete="off" required>
        </div>
        <div class="input-submit">
          <button class="submit-btn" id="submit" name="submit"></button>
          <label for="submit">Sign Up</label>
        </div>
        <div class="sign-up-link">
          <p>Already have an account? <a href="Login.php">Log In</a></p>
        </div>
      </form>
    </div>
  </div>
  <script src="./js/script.js"></script>
      <script type="module"
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
      <script nomodule
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <?php
    if(isset($_POST["submit"])){
      if(!empty($_POST['aname']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['confirm_password']) && !empty($_POST['phone']) && !empty($_POST['address'])){
        $aname = $_POST['aname'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];

        if($password !== $confirm_password){
          echo '<script>alert("Passwords do not match!");</script>';
        } else {
          $con = mysqli_connect('localhost', 'root', '', 'blissbistro');
          if (!$con) {
            die('<script>alert("Connection failed: ' . mysqli_connect_error() . '");</script>');
          }

          $query = mysqli_query($con, "SELECT * FROM admins WHERE email='".$email."'");
          if(!$query) {
            die('<script>alert("Query failed: ' . mysqli_error($con) . '");</script>');
          }
          
          $numrows = mysqli_num_rows($query);
          if($numrows == 0) {
            $sql = "INSERT INTO admins (aname, email, password, phone, address, confirm_password) VALUES('$aname', '$email', '$password', '$phone', '$address', '$confirm_password')";

            $result = mysqli_query($con, $sql);
            if($result){
              echo '<script>alert("Account Successfully Created");</script>';
            } else {
              echo '<script>alert("Insert query failed: ' . mysqli_error($con) . '");</script>';
            }
          } else {
            echo '<script>alert("That email already exists! Please try another one.");</script>';
          }
        }
      } else {
        echo '<script>alert("All fields are required!");</script>';
      }
    }
  ?>

</body>

</html>
