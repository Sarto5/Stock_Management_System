<?php
session_start();
include 'db.php';

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Report Query
$query = "
SELECT 
    p.name,
    p.buying_price,
    s.quantity,
    s.selling_price,
    s.total_price,

    (p.buying_price * s.quantity) AS total_cost,

    (s.total_price - (p.buying_price * s.quantity)) AS profit

FROM sales s
JOIN products p ON s.product_id = p.id
WHERE s.user_id = $user_id
ORDER BY s.id DESC
";

$result = $conn->query($query);

// Total Profit Summary
$total_profit_query = "
SELECT 
SUM(s.total_price - (p.buying_price * s.quantity)) AS total_profit
FROM sales s
JOIN products p ON s.product_id = p.id
WHERE s.user_id = $user_id
";

$total_result = $conn->query($total_profit_query);
$total_profit = $total_result->fetch_assoc()['total_profit'];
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
            <span>Sales Report</span>
            <span>Welcome, <?= $_SESSION['username'] ?></span>
        </div>

        <!-- Content -->
        <div class="content">

            <!-- Summary Cards -->
            <div class="card">
                <h3>Total Profit</h3>

                <p class="<?= ($total_profit >= 0) ? 'profit' : 'loss' ?>">
                    <?= number_format($total_profit, 2) ?> RWF
                </p>
            </div>

            <!-- Report Table -->
            <table>

                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Buying Price</th>
                    <th>Unit Selling Price</th>
                    <th>Total Cost</th>
                    <th>Total Sales</th>
                    <th>Profit / Loss</th>
                </tr>

                <?php while($row = $result->fetch_assoc()): ?>

                <tr>

                    <td><?= $row['name'] ?></td>

                    <td><?= $row['quantity'] ?></td>

                    <td><?= number_format($row['buying_price'], 2) ?></td>

                    <td><?= number_format($row['selling_price'], 2) ?></td>

                    <td><?= number_format($row['total_cost'], 2) ?></td>

                    <td><?= number_format($row['total_price'], 2) ?></td>

                    <td class="<?= ($row['profit'] >= 0) ? 'profit' : 'loss' ?>">

                        <?= number_format($row['profit'], 2) ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

</div>