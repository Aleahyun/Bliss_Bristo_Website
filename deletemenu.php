<?php
$host = 'localhost';
$dbname = 'blissbistro';
$username = 'root';
$password = '';

// Check if menu ID is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mid'])) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $mid = $_POST['mid'];

        // Fetch the menu item to display its details
        $stmt = $pdo->prepare('SELECT * FROM menus WHERE mid = ?');
        $stmt->execute([$mid]);
        $menu = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$menu) {
            echo "Menu item not found.";
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Menu</title>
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
        <h1>Confirm Deletion</h1>
        <p>Are you sure you want to delete the following menu item?</p>
        <table>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
            </tr>
            <tr>
                <td><?= htmlspecialchars($menu['name']) ?></td>
                <td><?= htmlspecialchars($menu['price']) ?></td>
                <td><?= htmlspecialchars($menu['text']) ?></td>
            </tr>
        </table>
        <form id="deleteForm" method="post" action="deleteConfirmedMenu.php">
            <input type="hidden" name="mid" value="<?= htmlspecialchars($menu['mid']) ?>">
            <button type="button" onclick="confirmDelete()">Confirm Delete</button>
            <button type="button" onclick="window.history.back();">Cancel</button>
        </form>
    </div>

    <script>
        function confirmDelete() {
            if (confirm('Are you sure you want to delete this menu item?')) {
                document.getElementById('deleteForm').submit();
            }
        }

        function confirmLogout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = 'logout.php';
            }
        }
    </script>
</body>
</html>
