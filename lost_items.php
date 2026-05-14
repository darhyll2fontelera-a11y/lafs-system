<?php
require "auth_check.php";
requireAdmin(); // ⛔ Block students
?>
<!DOCTYPE html>
<html>
<head>
    <title>Report Lost Item - PUP LAFS</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f4f4f4; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: maroon;
            padding: 15px 25px;
            color: white;
        }

        .back-btn {
            background: white;
            color: maroon;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .container { padding: 30px; }

        .upload-box {
            width: 220px;
            height: 220px;
            border: 2px dashed #ccc;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            background: white;
            font-size: 16px;
            color: #888;
            transition: border-color 0.3s;
        }
        .upload-box:hover { border-color: maroon; }

        .preview img { width: 220px; margin-top: 10px; border-radius: 10px; }

        input, textarea {
            display: block;
            margin-top: 10px;
            padding: 10px;
            width: 300px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }
        input:focus, textarea:focus { outline: none; border-color: maroon; }

        button[type="submit"] {
            margin-top: 15px;
            padding: 10px 25px;
            background: maroon;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
        }
        button[type="submit"]:hover { background: darkred; }
    </style>
</head>
<body>

<div class="header">
    <h2>PUP - LAFS | Report Lost Item</h2>
    <a href="dashboard.php" class="back-btn">⬅ Back</a>
</div>

<div class="container">
    <h2>Report a Lost Item</h2>

    <form action="upload.php" method="POST" enctype="multipart/form-data">

        <label class="upload-box" id="uploadLabel">
            <span>📷 Upload Image</span>
            <input type="file" name="image" id="fileInput" accept="image/*" required hidden>
        </label>

        <div class="preview" id="preview"></div>

        <input type="text"      name="item_name"     placeholder="Item Name"     required>
        <textarea               name="description"   placeholder="Description" rows="3"></textarea>
        <input type="text"      name="location_lost" placeholder="Location Found">

        <button type="submit"> Submit</button>
    </form>
</div>

<script>
    const fileInput  = document.getElementById("fileInput");
    const preview    = document.getElementById("preview");
    const uploadLabel = document.getElementById("uploadLabel");

    uploadLabel.addEventListener("click", () => fileInput.click());

    fileInput.addEventListener("change", function () {
        preview.innerHTML = "";
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.createElement("img");
                img.src = e.target.result;
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
</script>

</body>
</html>
