<?php
session_start(); // Start the session

// Check if user is logged in
if(!isset($_SESSION['email'])){ // Change 'username' to the session variable that holds user login information
    header("Location: login.php"); // Redirect to login page if user is not logged in
}
$host = 'localhost';
$dbname = 'blissbistro';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $menuCount = $pdo->query('SELECT COUNT(*) FROM menus')->fetchColumn();
    $reservationCount = $pdo->query('SELECT COUNT(*) FROM reservation')->fetchColumn();
    $reviewCount = $pdo->query('SELECT COUNT(*) FROM reviews')->fetchColumn();
} catch (PDOException $e) {
    $menuCount = $reservationCount = $reviewCount = 0;
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="shortcut icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="styles.css">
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
        <button class="logout-button" onclick="confirmLogout()">Logout</button>
    </div>
    <div class="main-content">
        <h1>Dashboard</h1>
        <div class="content">
            <div class="card">
                <h2>Menus</h2>
                <div class="progress-circle"><span class="count" id="menu-count"><?= $menuCount ?></span></div>
            </div>
            <div class="card">
                <h2>Reservations</h2>
                <div class="progress-circle"><span class="count" id="reservation-count"><?= $reservationCount ?></span></div>
            </div>
            <div class="card">
                <h2>Reviews</h2>
                <div class="progress-circle"><span class="count" id="review-count"><?= $reviewCount ?></span></div>
            </div>
        </div>
    </div>

    <script>
        async function fetchCounts() {
            const menuCount = await fetch('/api/menus_count.php').then(res => res.json());
            const reservationCount = await fetch('/api/reservations_count.php').then(res => res.json());
            const reviewCount = await fetch('/api/reviews_count.php').then(res => res.json());

            document.getElementById('menu-count').innerText = menuCount.count;
            document.getElementById('reservation-count').innerText = reservationCount.count;
            document.getElementById('review-count').innerText = reviewCount.count;
        }

        fetchCounts();

        function confirmLogout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = 'logout.php';
            }
        }
    </script>
</body>
</html>
