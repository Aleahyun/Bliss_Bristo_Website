<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$host = 'localhost';
$dbname = 'blissbistro';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle form submission to add a new menu item
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['price'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $text = $_POST['text'] ?? '';
        $photo = null;

        // Check if file is uploaded
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $photo = file_get_contents($_FILES['photo']['tmp_name']);
        }

        // Store the menu item in the database
        $stmt = $pdo->prepare("INSERT INTO menus (name, price, text, photo) VALUES (?, ?, ?, ?)");
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $price);
        $stmt->bindParam(3, $text);
        $stmt->bindParam(4, $photo, PDO::PARAM_LOB);
        $stmt->execute();

        header("Location: menu_management.php");
        exit();
    }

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
    <title>Menu Management</title>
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
        <h1>Menu Management</h1>
        <form method="post" action="menu_management.php" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Menu Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="text" name="text" placeholder="Description">
            <input type="file" name="photo" accept="image/*">
            <button type="submit">Add New Menu</button>
        </form>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>
            <?php foreach ($menus as $menu) : ?>
                <tr>
                    <td><?= htmlspecialchars($menu['mid']) ?></td>
                    <td><?= htmlspecialchars($menu['name']) ?></td>
                    <td><?= htmlspecialchars($menu['price']) ?></td>
                    <td><?= htmlspecialchars($menu['text']) ?></td>
                    <td>
                        <?php if ($menu['photo']) : ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($menu['photo']) ?>" alt="Menu Photo" style="max-width: 100px;">
                        <?php else : ?>
                            No Photo
                        <?php endif; ?>
                    </td>
                    <td>
                        <!-- Edit form -->
                        <form method="post" action="editMenu.php" style="display:inline;">
                            <input type="hidden" name="mid" value="<?= $menu['mid'] ?>">
                            <button type="submit" name="submit">Edit</button>
                        </form>
                        <br>
                        <!-- Delete form -->
                        <form method="post" action="deletemenu.php" style="display:inline;">
                            <input type="hidden" name="mid" value="<?= $menu['mid'] ?>">
                            <button type="submit" name="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <script>
        function confirmLogout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = 'logout.php';
            }
        }
    </script>
</body>
</html>
