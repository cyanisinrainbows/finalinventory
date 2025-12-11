

<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'inventory_db';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$msg = "";
// fetch single admin row (you mentioned there is only one admin)
$adminRow = $conn->query("SELECT * FROM admin LIMIT 1")->fetch_assoc();
$adminId = $adminRow ? (int)$adminRow['id'] : null;
$currentUsername = $adminRow ? $adminRow['username'] : '';

if (isset($_POST['update'])) {
    $newUsername = trim($_POST['username'] ?? '');
    $newPassword = $_POST['password'] ?? '';

    if ($newUsername === '') {
        $msg = "Username cannot be empty.";
    } else {
        if ($adminId === null) {
            // No admin row exists — insert
            if ($newPassword === '') {
                // require password on first time
                $msg = "Please provide a password to create admin account.";
            } else {
                $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, SHA2(?,256))");
                $stmt->bind_param("ss", $newUsername, $newPassword);
                if ($stmt->execute()) {
                    $msg = "Admin account created.";
                    $_SESSION['admin'] = $newUsername;
                    // refresh values
                    $adminRow = $conn->query("SELECT * FROM admin LIMIT 1")->fetch_assoc();
                    $adminId = (int)$adminRow['id'];
                    $currentUsername = $adminRow['username'];
                } else {
                    $msg = "Error creating admin account.";
                }
                $stmt->close();
            }
        } else {
            // admin exists: update username and possibly password
            if ($newPassword === '') {
                $stmt = $conn->prepare("UPDATE admin SET username = ? WHERE id = ?");
                $stmt->bind_param("si", $newUsername, $adminId);
            } else {
                $stmt = $conn->prepare("UPDATE admin SET username = ?, password = SHA2(?,256) WHERE id = ?");
                $stmt->bind_param("ssi", $newUsername, $newPassword, $adminId);
            }

            if ($stmt->execute()) {
                $msg = "Account updated successfully.";
                $_SESSION['admin'] = $newUsername;
                // refresh current username
                $currentUsername = $newUsername;
            } else {
                $msg = "Error updating account.";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; margin:0; padding:0; }
        .nav {
            background: #222;
            display: flex;
            padding: 15px 25px;
            align-items: center;
            justify-content: space-between;
            color: white;
        }
        .nav-left { display: flex; gap: 25px; align-items: center; }
        .nav-left a { color: #ddd; text-decoration: none; font-weight: bold; }
        .nav-left a:hover { color: white; }
        .nav-right a { color: #ff4e4e; font-weight: bold; text-decoration: none; }
        .nav-right a:hover { color: #ff7b7b; }

        .container { width: 85%; margin:auto; margin-top:20px; }
        .card { background:white; padding:20px; border-radius:8px; margin-bottom:20px; }
        input { width:100%; padding:8px; margin:8px 0; }
        button { padding:10px 15px; background:#4CAF50; border:none; color:white; cursor:pointer; }
        button:hover { background:#45a049; }
        .msg { margin-bottom:12px; padding:10px; border-radius:6px; }
        .msg.success { background:#e6ffed; color:#1a7f36; }
        .msg.error { background:#ffecec; color:#b02a2a; }
        .navbar {
    background:#333;
    color:white;
    padding:15px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    font-family: Arial;
}

.nav-left {
    display:flex;
    align-items:center;
}

.nav-logo {
    height: 100px;
    margin-right: 10px;
}

.nav-links a {
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:16px;
}

.nav-links a:hover {
    text-decoration:underline;
}

.logout-btn {
    color: #ff6b6b;
}

    </style>
</head>
<body>

<div class="nav">
    <div class="nav-left">
        <a href="dashboard.php">Dashboard</a>
        <a href="items.php">Items</a>
        <a href="reports.php">Reports</a>
        <a href="settings.php">Settings</a>
    </div>
    <div class="nav-right">
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Account Settings</h2>

    <div class="card">
        <?php if ($msg): ?>
            <?php $cls = strpos($msg, 'Error') === 0 || strpos($msg, 'cannot') !== false ? 'error' : 'success'; ?>
            <div class="msg <?= $cls ?>"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($currentUsername) ?>" required>

            <label>New Password (leave empty to keep current)</label>
            <input type="password" name="password" placeholder="New password">

            <button type="submit" name="update">Update Account</button>
        </form>
    </div>

   
</div>

</body>
</html>
