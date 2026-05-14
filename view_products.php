<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE user_id=? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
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
            <span>My Products</span>
            <span>Welcome, <?= $_SESSION['username'] ?></span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="table-container">

                <!-- Search -->
                <div class="search-bar">
                    <h2>Stock Inventory</h2>

                    <input type="text" id="searchInput" placeholder="Search product...">
                </div>

                <!-- Table -->
                <table id="productTable">

                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Buying Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>

                    <?php while($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td><?= $row['name'] ?></td>

                        <td>
                            <span class="category">
                                <?= $row['category'] ?>
                            </span>
                        </td>

                        <td><?= $row['quantity'] ?></td>

                        <td>
                            <?= number_format($row['buying_price'], 2) ?> RWF
                        </td>

                        <td>

                            <?php if($row['quantity'] <= 5): ?>

                                <span class="low-stock">
                                    Low Stock
                                </span>

                            <?php else: ?>

                                <span class="good-stock">
                                    Available
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <a class="btn-sell"
                               href="sell_product.php?id=<?= $row['id'] ?>">
                               Sell
                            </a>

                            <a class="btn-edit"
                               href="edit_product.php?id=<?= $row['id'] ?>">
                               Edit
                            </a>

                            <a class="btn-delete"
                               href="delete_product.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Delete this product?')">
                               Delete
                            </a>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- Search Script -->
<script>
const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function() {

    let filter = searchInput.value.toLowerCase();

    let rows = document.querySelectorAll("#productTable tr");

    rows.forEach((row, index) => {

        if(index === 0) return;

        let text = row.innerText.toLowerCase();

        row.style.display = text.includes(filter) ? "" : "none";

    });
});
</script>