<?php
require "auth_check.php";
requireAdmin(); // ⛔ Block students

require_once "db.php";         // PDO → $pdo
require_once "notif_helper.php";

$conn = new mysqli("localhost", "root", "", "lafs");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_POST['id']); // sanitize

// ── Fetch item name BEFORE updating so we can use it in the notification ──
$row = $conn->query("SELECT item_name FROM lost_items WHERE id = $id")->fetch_assoc();
$item_name = $row['item_name'] ?? "Item #$id";

// ── Mark as claimed ────────────────────────────────────────────────────────
$conn->query("UPDATE lost_items SET status='claimed' WHERE id=$id");

// ── 🔔 Notify all students that this item has been claimed ─────────────────
$actor = $_SESSION['fullname'] ?? 'Admin';
notif_broadcast(
    "Item <strong>" . htmlspecialchars($item_name) . "</strong> has been marked as <strong>Claimed</strong>.",
    'claimed',
    $id,
    $actor
);
// ───────────────────────────────────────────────────────────────────────────

header("Location: lost_gallery.php");
exit();
?>
