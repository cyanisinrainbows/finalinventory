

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

/* ------------------------
    ADD ITEM
------------------------ */
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO items (name, description, quantity, price) 
                  VALUES ('$name', '$description', '$quantity', '$price')");
    header("Location: dashboard.php");
}

/* ------------------------
    DELETE ITEM
------------------------ */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM items WHERE id = $id");
    header("Location: dashboard.php");
}

/* ------------------------
    UPDATE ITEM
------------------------ */
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $conn->query("
        UPDATE items 
        SET name='$name', description='$description', quantity='$quantity', price='$price' 
        WHERE id=$id
    ");

    header("Location: dashboard.php");
}

/* ------------------------
    FETCH ITEMS
------------------------ */
$items = $conn->query("SELECT * FROM items");

/* ------------------------
    STOCK COUNT (NEW)
------------------------ */
$totalStock = $conn->query("SELECT SUM(quantity) AS total FROM items")->fetch_assoc()['total'];

/* ------------------------
    EDIT MODE CHECK
------------------------ */
$editItem = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editItem = $conn->query("SELECT * FROM items WHERE id = $id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; margin:0; padding:0; }

        /* ---------------------------------
             NEW NAVIGATION BAR STYLE
        ---------------------------------- */
        .nav {
            background: #222;
            display: flex;
            padding: 15px 25px;
            align-items: center;
            justify-content: space-between;
            color: white;
        }
        .nav-left {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        .nav-left a {
            color: #ddd;
            text-decoration: none;
            font-weight: bold;
        }
        .nav-left a:hover {
            color: white;
        }
        .nav-right a {
            color: #ff4e4e;
            font-weight: bold;
            text-decoration: none;
        }
        .nav-right a:hover {
            color: #ff7b7b;
        }

        .container { width: 85%; margin:auto; margin-top:20px; }

        .form-box { background:white; padding:20px; border-radius:8px; margin-bottom:20px; }
        input, textarea { width:100%; padding:8px; margin:8px 0; }
        button { padding:10px 15px; background:#4CAF50; border:none; color:white; cursor:pointer; }
        button:hover { background:#45a049; }

        table { width:100%; border-collapse:collapse; background:white; }
        th, td { padding:12px; border:1px solid #ddd; text-align:center; }

        .low { color: white; background: red; padding: 4px 8px; border-radius:5px; }
        .medium { color: white; background: orange; padding: 4px 8px; border-radius:5px; }
        .high { color: white; background: green; padding: 4px 8px; border-radius:5px; }

        a { text-decoration:none; color:#007BFF; }
        a:hover { text-decoration:underline; }

        .stock-box { background:white; padding:15px; margin-bottom:20px; border-radius:8px; }
    </style>
</head>

<body>

<!-- NEW NAV BAR -->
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

    <!-- STOCK COUNT DISPLAY -->
    <div class="stock-box">
        <h3>Total Stock Available: <strong><?= $totalStock ?? 0 ?></strong></h3>
    </div>

    <!-- ADD / EDIT FORM -->
    <div class="form-box">
        <h3><?= $editItem ? "Edit Item" : "Add New Item" ?></h3>

        <form method="POST">

            <?php if ($editItem): ?>
                <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
            <?php endif; ?>

            <input type="text" name="name" placeholder="Item Name" 
                value="<?= $editItem['name'] ?? '' ?>" required>

            <textarea name="description" placeholder="Description" required><?= $editItem['description'] ?? '' ?></textarea>

            <input type="number" name="quantity" placeholder="Quantity" 
                value="<?= $editItem['quantity'] ?? '' ?>" required>

            <input type="number" step="0.01" name="price" placeholder="Price" 
                value="<?= $editItem['price'] ?? '' ?>" required>

            <?php if ($editItem): ?>
                <button type="submit" name="update">Update Item</button>
                <a href="dashboard.php">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add">Add Item</button>
            <?php endif; ?>

        </form>
    </div>

    <!-- ITEMS TABLE -->
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Stock Status</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($row = $items->fetch_assoc()): ?>

                <?php
                // ⚡ Stock logic
                if ($row['quantity'] <= 10) {
                    $status = "<span class='low'>Low Stock</span>";
                } elseif ($row['quantity'] <= 50) {
                    $status = "<span class='medium'>Medium Stock</span>";
                } else {
                    $status = "<span class='high'>High Stock</span>";
                }
                ?>

                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $status ?></td>
                    <td><?= $row['price'] ?></td>

                    <td>
                        <a href="dashboard.php?edit=<?= $row['id'] ?>">Edit</a> |
                        <a href="dashboard.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')">Delete</a>
                    </td>
                </tr>

            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
