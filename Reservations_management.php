<?php
session_start(); // Start the session

// Check if user is logged in
if (!isset($_SESSION['email'])) { // Check if the user is logged in
    header("Location: login.php"); // Redirect to login page if user is not logged in
    exit();
}

$host = 'localhost';
$dbname = 'blissbistro';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $rid = $_POST['rid'];

        if ($_POST['action'] === 'edit') {
            $status = $_POST['status'];
            $stmt = $pdo->prepare("UPDATE reservation SET status = ? WHERE rid = ?");
            $stmt->execute([$status, $rid]);
            $_SESSION['message'] = "Edited successfully";
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM reservation WHERE rid = ?");
            $stmt->execute([$rid]);
        }

        header("Location: reservations_management.php");
        exit();
    }

    $stmt = $pdo->query('SELECT * FROM reservation');
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation Management</title>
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
    <style>
        .message {
            color: green;
            font-weight: bold;
        }
    </style>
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
    <div class="main-content">
        <h1>Reservation Management</h1>
        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="message">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']); // Clear the message after displaying it
        }
        ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Persons</th>
                <th>Date</th>
                <th>Time</th>
                <th>Message</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= htmlspecialchars($reservation['rid']) ?></td>
                    <td><?= htmlspecialchars($reservation['name']) ?></td>
                    <td><?= htmlspecialchars($reservation['phone']) ?></td>
                    <td><?= htmlspecialchars($reservation['person']) ?></td>
                    <td><?= htmlspecialchars($reservation['date']) ?></td>
                    <td><?= htmlspecialchars($reservation['time']) ?></td>
                    <td><?= htmlspecialchars($reservation['message']) ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="rid" value="<?= htmlspecialchars($reservation['rid']) ?>">
                            <select name="status">
                                <option value="Not confirmed" <?= $reservation['status'] === 'Not confirmed' ? 'selected' : '' ?>>Not confirmed</option>
                                <option value="Reserved table" <?= $reservation['status'] === 'Reserved table' ? 'selected' : '' ?>>Reserved table</option>
                            </select>
                    </td>
                    <td>
                            <button type="submit" name="action" value="edit">Edit</button>
                        </form>
                        <form method="POST" onsubmit="return confirmDelete();" style="display:inline;">
                            <input type="hidden" name="rid" value="<?= htmlspecialchars($reservation['rid']) ?>">
                            <button type="submit" name="action" value="delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
