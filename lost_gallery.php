<?php
require "auth_check.php";
$conn = new mysqli("localhost", "root", "", "lafs");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lost Items Gallery - PUP LAFS</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI'; background: #f4f4f4; }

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
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .card:hover { transform: scale(1.02); }
        .card img { width: 100%; height: 200px; object-fit: cover; }
        .card-body { padding: 10px; }
        .card-body h4 { margin: 0 0 5px; }

        /* MODAL */
        #modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .modal-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 340px;
            text-align: center;
        }
        .modal-box img { width: 100%; border-radius: 10px; margin-bottom: 10px; }
        .modal-box h3 { margin: 5px 0; }
        .modal-box p  { color: #555; font-size: 14px; margin: 3px 0; }

        .claim-btn {
            background: green;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 10px;
            cursor: pointer;
            font-size: 15px;
        }

        .delete-btn {
            background: crimson;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 10px;
            margin-left: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        .close-btn {
            background: #ccc;
            color: #333;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            margin-top: 10px;
            cursor: pointer;
        }

        .student-notice {
            background: #fff3cd;
            color: #856404;
            padding: 10px 20px;
            font-size: 14px;
            border-bottom: 1px solid #ffc107;
        }

        .empty-msg {
            text-align: center;
            padding: 60px;
            color: #888;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Lost Items Gallery</h2>
    <a href="dashboard.php" class="back-btn">⬅ Back</a>
</div>

<?php if (isStudent()): ?>
<div class="student-notice">
    📋 You are viewing as a <strong>Student</strong>. You can browse lost items for reference only.
</div>
<?php endif; ?>

<div class="container">
    <div class="gallery">

    <?php
    $result = $conn->query("SELECT * FROM lost_items WHERE status='lost' ORDER BY id DESC");

    if ($result->num_rows === 0) {
        echo '<p class="empty-msg">No lost items found.</p>';
    }

    while ($row = $result->fetch_assoc()):
    ?>

    <div class="card" onclick="openModal(
        '<?php echo $row['id']; ?>',
        '<?php echo htmlspecialchars($row['image']); ?>',
        '<?php echo addslashes(htmlspecialchars($row['item_name'])); ?>',
        '<?php echo addslashes(htmlspecialchars($row['description'])); ?>',
        '<?php echo addslashes(htmlspecialchars($row['location_lost'])); ?>'
    )">
        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Item image">
        <div class="card-body">
            <h4><?php echo htmlspecialchars($row['item_name']); ?></h4>
            <p style="font-size:12px;color:#888;"><?php echo htmlspecialchars($row['location_lost']); ?></p>
        </div>
    </div>

    <?php endwhile; ?>

    </div>
</div>

<!-- MODAL -->
<div id="modal">
    <div class="modal-box">
        <img id="modalImg" src="" alt="Item">
        <h3 id="modalName"></h3>
        <p id="modalDesc"></p>
        <p id="modalLoc" style="color:#888;"></p>

        <?php if (isAdmin()): ?>
        <!-- Admin: can claim and delete -->
        <form method="POST" action="claim.php" style="display:inline;">
            <input type="hidden" name="id" id="modalId">
            <button type="submit" class="claim-btn"> Claim Item</button>
        </form>

        <button class="delete-btn" onclick="deleteItem()">🗑 Delete</button>
        <form method="POST" action="delete_item.php" id="deleteForm" style="display:none;">
            <input type="hidden" name="id" id="deleteId">
        </form>

        <?php else: ?>
        <!-- Student: view only notice -->
        <p style="margin-top:15px;color:gray;font-style:italic;">
            👁 Viewing only — Go to OSAS Office for further instructions.
        </p>
        <?php endif; ?>

        <br>
        <button class="close-btn" onclick="closeModal()">Close</button>
    </div>
</div>

<script>
function openModal(id, image, name, desc, loc) {
    document.getElementById("modal").style.display = "flex";
    document.getElementById("modalImg").src  = "uploads/" + image;
    document.getElementById("modalName").innerText = name;
    document.getElementById("modalDesc").innerText = desc;
    document.getElementById("modalLoc").innerText  = "Found in:    " + loc;
    <?php if (isAdmin()): ?>
    document.getElementById("modalId").value   = id;
    document.getElementById("deleteId").value  = id;
    <?php endif; ?>
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
}

<?php if (isAdmin()): ?>
function deleteItem() {
    if (confirm("Are you sure you want to delete this item?")) {
        document.getElementById("deleteForm").submit();
    }
}
<?php endif; ?>
</script>

</body>
</html>
