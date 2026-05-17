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

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
        $reviewid = $_POST['reviewid'];

        // Prepare the delete statement
        $stmt = $pdo->prepare('DELETE FROM reviews WHERE reviewid = ?');
        $stmt->execute([$reviewid]);

        // Redirect to the same page to avoid resubmission
        header('Location: reviews_management.php');
        exit();
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Review Management</title>
    <link rel="shortcut icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="styles.css">
    <script>
        function confirmDelete() {
            return confirm('Are you sure you want to delete this row?');
        }
        
        function confirmLogout() {
            return confirm('Are you sure you want to log out?');
        }
   
    </script>
</head>
<body>
    <div class="container">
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
        <div class="main-content">
            <h1>Review Management</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Comment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $stmt = $pdo->query('SELECT * FROM reviews');
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>{$row['reviewid']}</td>";
                            echo "<td>{$row['name']}</td>";
                            echo "<td>{$row['phone']}</td>";
                            echo "<td>{$row['email']}</td>";
                            echo "<td>{$row['comment']}</td>";
                            echo "<td>
                                    <form method='POST' onsubmit='return confirmDelete();' style='display:inline;'>
                                        <input type='hidden' name='reviewid' value='{$row['reviewid']}'>
                                        <button type='submit' name='delete'>Delete</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    } catch (PDOException $e) {
                        echo "Error: " . $e->getMessage();
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
