<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Total Products */
$total_products = $conn->query("
    SELECT COUNT(*) as total
    FROM products
    WHERE user_id = $user_id
")->fetch_assoc()['total'];

/* Total Stock */
$total_stock = $conn->query("
    SELECT SUM(quantity) as total
    FROM products
    WHERE user_id = $user_id
")->fetch_assoc()['total'];

/* Total Sales */
$total_sales = $conn->query("
    SELECT SUM(total_price) as total
    FROM sales
    WHERE user_id = $user_id
")->fetch_assoc()['total'];

/* Total Profit */
$total_profit = $conn->query("
SELECT 
SUM(
    s.total_price - (p.buying_price * s.quantity)
) as total

FROM sales s
JOIN products p ON s.product_id = p.id

WHERE s.user_id = $user_id
")->fetch_assoc()['total'];

/* Low Stock Products */
$low_stock = $conn->query("
    SELECT *
    FROM products
    WHERE quantity <= 5
    AND user_id = $user_id
");
?>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

<div class="dashboard">

<!-- Sidebar -->
<div class="sidebar">

    <h2>StockSys</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="add_product.php">Add Product</a>
    <a href="sell_product.php">Sell Product</a>
    <a href="view_products.php">View Products</a>
    <a href="report.php">Reports</a>
    <a href="logout.php">Logout</a>

</div>

<!-- Main -->
<div class="main">

<!-- Topbar -->
<div class="topbar">

    <span>Business Dashboard</span>

    <span>
        Welcome,
        <?= $_SESSION['username'] ?>
    </span>

</div>

<!-- Content -->
<div class="content">

<h1 class="page-title">
    Dashboard Overview
</h1>

<!-- Statistics -->
<div class="stats-grid">

    <div class="stat-card">

        <div class="stat-title">
            Total Products
        </div>

        <div class="stat-value">
            <?= $total_products ?>
        </div>

    </div>

    <div class="stat-card">

        <div class="stat-title">
            Total Stock
        </div>

        <div class="stat-value">
            <?= $total_stock ?: 0 ?>
        </div>

    </div>

    <div class="stat-card">

        <div class="stat-title">
            Total Sales
        </div>

        <div class="stat-value">
            <?= number_format($total_sales ?: 0) ?>
        </div>

    </div>

    <div class="stat-card">

        <div class="stat-title">
            Total Profit
        </div>

        <div class="stat-value">

            <?= number_format($total_profit ?: 0) ?>

        </div>

    </div>

</div>

<!-- Quick Actions -->
<div class="section">

    <h2 class="section-title">
        Quick Actions
    </h2>

    <div class="action-grid">

        <a href="add_product.php"
           class="action-card">

            <h3>Add Product</h3>

            <p>
                Add new items into stock
            </p>

        </a>

        <a href="sell_product.php"
           class="action-card">

            <h3>Sell Product</h3>

            <p>
                Record product sales
            </p>

        </a>

        <a href="view_products.php"
           class="action-card">

            <h3>View Products</h3>

            <p>
                Manage inventory stock
            </p>

        </a>

        <a href="report.php"
           class="action-card">

            <h3>Reports</h3>

            <p>
                Analyze business profit
            </p>

        </a>

    </div>

</div>

<!-- Low Stock Alert -->
<div class="section">

    <h2 class="section-title">
        Stock Alerts
    </h2>

    <?php if($low_stock->num_rows > 0): ?>

        <?php while($row = $low_stock->fetch_assoc()): ?>

        <div class="alert-box alert-danger">

            <?= $row['name'] ?>

            is running low

            (<?= $row['quantity'] ?> left)

        </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="alert-box alert-success">

            All products are sufficiently stocked

        </div>

    <?php endif; ?>

</div>

</div>
</div>
</div>