<?php
$host = 'localhost';
$dbname = 'blissbistro';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mid'])) {
        $mid = $_POST['mid'];

        // Handle form submission to update menu item
        if (isset($_POST['name'], $_POST['price'], $_POST['text'])) {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $text = $_POST['text'];
            $photo = null;

            // Check if a new photo is uploaded
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $photo = file_get_contents($_FILES['photo']['tmp_name']);
            }

            if ($photo) {
                // Update the menu item with new photo
                $stmt = $pdo->prepare('UPDATE menus SET name = ?, price = ?, text = ?, photo = ? WHERE mid = ?');
                $stmt->execute([$name, $price, $text, $photo, $mid]);
            } else {
                // Update the menu item without changing the photo
                $stmt = $pdo->prepare('UPDATE menus SET name = ?, price = ?, text = ? WHERE mid = ?');
                $stmt->execute([$name, $price, $text, $mid]);
            }

            // Redirect back to menu management page
            header("Location: menu_management.php");
            exit();
        }

        // Fetch the menu item to display its details
        $stmt = $pdo->prepare('SELECT * FROM menus WHERE mid = ?');
        $stmt->execute([$mid]);
        $menu = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$menu) {
            echo "Menu item not found.";
            exit;
        }
    } else {
        echo "Invalid request.";
        exit;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu</title>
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
                <li><a href="signup.php">Sign up</a></li>
            </ul>
        </nav>
        <button class="logout-button" onclick="confirmLogout()">Logout</button>
    </div>
    <div class="main-content">
        <h1>Edit Menu</h1>
        <form method="post" action="editMenu.php" enctype="multipart/form-data">
            <!-- Hidden input to pass menu ID -->
            <input type="hidden" name="mid" value="<?= htmlspecialchars($menu['mid']) ?>">
            <table>
                <tr>
                    <td>Menu Name:</td>
                    <td><input type="text" name="name" value="<?= htmlspecialchars($menu['name']) ?>" required></td>
                </tr>
                <tr>
                    <td>Price:</td>
                    <td><input type="number" step="0.01" name="price" value="<?= htmlspecialchars($menu['price']) ?>" required></td>
                </tr>
                <tr>
                    <td>Description:</td>
                    <td><input type="text" name="text" value="<?= htmlspecialchars($menu['text']) ?>"></td>
                </tr>
                <tr>
                    <td>Current Photo:</td>
                    <td>
                        <?php if ($menu['photo']) : ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($menu['photo']) ?>" alt="Menu Photo" style="max-width: 100px;">
                        <?php else : ?>
                            No Photo
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>New Photo (optional):</td>
                    <td><input type="file" name="photo" accept="image/*"></td>
                </tr>
            </table>
            <button type="submit">Update Menu</button>
        </form>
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
