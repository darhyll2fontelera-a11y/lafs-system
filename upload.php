<?php
require "auth_check.php";
requireAdmin(); // ⛔ Block students

require_once "db.php";         // PDO → $pdo
require_once "notif_helper.php";

// Keep mysqli for existing queries in this file
$conn = new mysqli("localhost", "root", "", "lafs");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_name   = $conn->real_escape_string($_POST['item_name']);
    $description = $conn->real_escape_string($_POST['description']);
    $location    = $conn->real_escape_string($_POST['location_lost']);

    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newName    = time() . "_" . basename($image);
    $targetFile = $uploadDir . $newName;

    if (move_uploaded_file($tmp, $targetFile)) {
        $sql = "INSERT INTO lost_items (item_name, description, location_lost, image)
                VALUES ('$item_name', '$description', '$location', '$newName')";

        if ($conn->query($sql) === TRUE) {

            // ── 🔔 Notify all students about the new lost item ──
            $actor = $_SESSION['fullname'] ?? 'Admin';
            notif_broadcast(
                "A new lost item has been added: <strong>" . htmlspecialchars($item_name) . "</strong>. Check the gallery!",
                'lost',
                $conn->insert_id,
                $actor
            );
            // ────────────────────────────────────────────────────

            header("Location: lost_gallery.php");
            exit();
        } else {
            echo "Database Error: " . $conn->error;
        }
    } else {
        echo "❌ Upload failed. Check folder permissions.";
    }
}
?>
