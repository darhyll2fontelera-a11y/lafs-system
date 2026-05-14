<?php
require "auth_check.php";
requireAdmin(); // ⛔ Block students

$conn = new mysqli("localhost", "root", "", "lafs");

$id = intval($_POST['id']); // sanitize

// Get image filename before deleting
$res = $conn->query("SELECT image FROM lost_items WHERE id=$id");
if ($res && $row = $res->fetch_assoc()) {
    $imagePath = "uploads/" . $row['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath); // Delete image file from server
    }
}

$conn->query("DELETE FROM lost_items WHERE id=$id");

header("Location: lost_gallery.php");
exit();
?>
