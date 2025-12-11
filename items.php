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

$items = $conn->query("SELECT * FROM items");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Items</title>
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

        table { width:100%; border-collapse:collapse; background:white; }
        th, td { padding:12px; border:1px solid #ddd; text-align:center; }
        .low { color: white; background: red; padding: 4px 8px; border-radius:5px; }
        .medium { color: white; background: orange; padding: 4px 8px; border-radius:5px; }
        .high { color: white; background: green; padding: 4px 8px; border-radius:5px; }

        a { text-decoration:none; color:#007BFF; }
        a:hover { text-decoration:underline; }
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
    height: 35px;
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
    <h2>Items</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Stock Status</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $items->fetch_assoc()): ?>
                <?php
                if ($row['quantity'] <= 10) {
                    $status = "<span class='low'>Low Stock</span>";
                } elseif ($row['quantity'] <= 50) {
                    $status = "<span class='medium'>Medium Stock</span>";
                } else {
                    $status = "<span class='high'>High Stock</span>";
                }
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= (int)$row['quantity'] ?></td>
                    <td><?= $status ?></td>
                    <td><?= htmlspecialchars($row['price']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
