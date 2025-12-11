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

// Totals and counts
$totalItemsResult = $conn->query("SELECT COUNT(*) AS total_items, SUM(quantity) AS total_stock FROM items");
$totals = $totalItemsResult->fetch_assoc();
$totalItems = (int)$totals['total_items'];
$totalStock = (int)$totals['total_stock'];

$lowRes = $conn->query("SELECT COUNT(*) AS cnt FROM items WHERE quantity <= 10")->fetch_assoc();
$mediumRes = $conn->query("SELECT COUNT(*) AS cnt FROM items WHERE quantity > 10 AND quantity <= 50")->fetch_assoc();
$highRes = $conn->query("SELECT COUNT(*) AS cnt FROM items WHERE quantity > 50")->fetch_assoc();

$lowCount = (int)$lowRes['cnt'];
$mediumCount = (int)$mediumRes['cnt'];
$highCount = (int)$highRes['cnt'];

function pct($count, $total) {
    if ($total === 0) return 0;
    return round(($count / $total) * 100, 1);
}

$lowPct = pct($lowCount, $totalItems);
$mediumPct = pct($mediumCount, $totalItems);
$highPct = pct($highCount, $totalItems);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports</title>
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

        .bars { display:block; margin-top:10px; }
        .bar {
            height:28px;
            border-radius:4px;
            margin-bottom:10px;
            color: white;
            display:flex;
            align-items:center;
            padding-left:10px;
            font-weight:bold;
        }
        .bar-low { background: #e74c3c; }
        .bar-medium { background: #f39c12; }
        .bar-high { background: #27ae60; }

        .stats-grid { display:flex; gap:20px; margin-top:10px; }
        .stat { background:#fff; padding:15px; border-radius:8px; flex:1; text-align:center; }
        .stat h3 { margin:0 0 8px 0; }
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
    <h2>Stock Reports</h2>

    <div class="card">
        <div class="stats-grid">
            <div class="stat">
                <h3>Total Items</h3>
                <p style="font-size:20px;"><strong><?= $totalItems ?></strong></p>
            </div>
            <div class="stat">
                <h3>Total Stock Quantity</h3>
                <p style="font-size:20px;"><strong><?= $totalStock ?></strong></p>
            </div>
            <div class="stat">
                <h3>Low Stock (%)</h3>
                <p style="font-size:20px;"><strong><?= $lowPct ?>%</strong></p>
            </div>
            <div class="stat">
                <h3>Medium Stock (%)</h3>
                <p style="font-size:20px;"><strong><?= $mediumPct ?>%</strong></p>
            </div>
            <div class="stat">
                <h3>High Stock (%)</h3>
                <p style="font-size:20px;"><strong><?= $highPct ?>%</strong></p>
            </div>
        </div>

        <div style="margin-top:20px;">
            <h4>Distribution</h4>
            <div class="bars">
                <div class="bar bar-low" style="width: <?= $lowPct ?>%;">Low <?= $lowPct ?>%</div>
                <div class="bar bar-medium" style="width: <?= $mediumPct ?>%;">Medium <?= $mediumPct ?>%</div>
                <div class="bar bar-high" style="width: <?= $highPct ?>%;">High <?= $highPct ?>%</div>
            </div>
            <p style="font-size:12px;color:#666;margin-top:8px;">Bars represent percentage of items that fall in each stock range.</p>
        </div>
    </div>
</div>

</body>
</html>
