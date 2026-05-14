<?php
require "auth_check.php";
requireAdmin(); // ⛔ Block students

$conn = new mysqli("localhost", "root", "", "lafs");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Claimed Items - PUP LAFS</title>
    <style>
        body { font-family: 'Segoe UI'; background: #f4f4f4; margin: 0; }

        .header {
            background: maroon;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-btn {
            background: white;
            color: maroon;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .container { padding: 20px; }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .card img { width: 100%; height: 180px; object-fit: cover; }
        .card-body { padding: 12px; }
        .card-body h4 { margin: 0 0 5px; }
        .card-body p  { font-size: 13px; color: #666; }

        .badge {
            display: inline-block;
            background: green;
            color: white;
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 20px;
            margin-top: 5px;
        }

        .empty-msg { text-align: center; padding: 60px; color: #888; font-size: 18px; }
    </style>
</head>
<body>

<div class="header">
    <h2> Claimed Items</h2>
    <a href="dashboard.php" class="back-btn">⬅ Back</a>
</div>

<div class="container">
    <div class="gallery">

    <?php
    $result = $conn->query("SELECT * FROM lost_items WHERE status='claimed' ORDER BY id DESC");

    if ($result->num_rows === 0) {
        echo '<p class="empty-msg">No claimed items yet.</p>';
    }

    while ($row = $result->fetch_assoc()):
    ?>

    <div class="card">
        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Item">
        <div class="card-body">
            <h4><?php echo htmlspecialchars($row['item_name']); ?></h4>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <p>Found in:   <?php echo htmlspecialchars($row['location_lost']); ?></p>
            <span class="badge"> Claimed</span>
        </div>
    </div>

    <?php endwhile; ?>

    </div>
</div>

</body>
</html>
