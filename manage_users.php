<?php
require "auth_check.php";
requireAdmin(); //  Block students

$conn = new mysqli("localhost", "root", "", "lafs");

$message = "";

// Handle role change
if (isset($_POST['change_role'])) {
    $uid  = intval($_POST['user_id']);
    $role = $_POST['new_role'] === 'admin' ? 'admin' : 'student';
    $conn->query("UPDATE users SET role='$role' WHERE id=$uid");
    $message = "Role updated successfully!";
}

// Handle delete user
if (isset($_POST['delete_user'])) {
    $uid = intval($_POST['user_id']);
    $conn->query("DELETE FROM users WHERE id=$uid");
    $message = "User deleted.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - PUP LAFS</title>
    <style>
        body { font-family: 'Segoe UI'; background: #f4f4f4; margin: 0; }

        .header {
            background: maroon;
            color: white;
            padding: 15px 20px;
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

        .container { padding: 25px; }

        .msg { background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px; }

        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        th { background: maroon; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge.admin   { background: gold;  color: #333; }
        .badge.student { background: #cce5ff; color: #004085; }

        select { padding: 5px 8px; border-radius: 6px; border: 1px solid #ccc; }

        .btn-save { background: green;  color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; }
        .btn-del  { background: crimson; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; margin-left: 5px; }
    </style>
</head>
<body>

<div class="header">
    <h2> Manage Users</h2>
    <a href="dashboard.php" class="back-btn">⬅ Back</a>
</div>

<div class="container">

    <?php if ($message): ?>
    <div class="msg">✅ <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th> </th>
                <th>Student Number</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $users = $conn->query("SELECT * FROM users ORDER BY id ASC");
        while ($u = $users->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo htmlspecialchars($u['student_number']); ?></td>
            <td><?php echo htmlspecialchars($u['fullname']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td>
                <span class="badge <?php echo $u['role']; ?>">
                    <?php echo $u['role'] === 'admin' ? ' Admin' : ' Student'; ?>
                </span>
            </td>
            <td>
                <!-- Change role form -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                    <select name="new_role">
                        <option value="student" <?php echo $u['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                        <option value="admin"   <?php echo $u['role'] === 'admin'   ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <button type="submit" name="change_role" class="btn-save">Save</button>
                </form>

                <!-- Delete form (protect current admin from deleting themselves) -->
                <?php if ($u['student_number'] !== $_SESSION['student_number']): ?>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?');">
                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                    <button type="submit" name="delete_user" class="btn-del"> Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
