<?php
// db.php â€” PDO connection (required by notif_helper.php and other files)
$host   = "sql107.infinityfree.com";
$dbname = "if0_41908746_lafs";       
$user   = "if0_41908746";            
$pass   = "CBR12345678910";
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
