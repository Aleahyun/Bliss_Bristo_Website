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

        // Delete the menu item from the database
        $stmt = $pdo->prepare('DELETE FROM menus WHERE mid = ?');
        $stmt->execute([$mid]);

        // Redirect back to menu management page or display a success message
        header("Location: menu_management.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
    exit;
}
?>
