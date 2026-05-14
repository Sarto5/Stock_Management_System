<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

// Get products from stock
$products = $conn->query("SELECT * FROM products WHERE user_id = $user_id");

if (isset($_POST['sell'])) {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $unit_price = $_POST['unit_price'];

    // Calculate total
    $total_price = $quantity * $unit_price;

    // Save sale
    $stmt = $conn->prepare("INSERT INTO sales(product_id, user_id, quantity, selling_price, total_price) VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("iiidd", $product_id, $user_id, $quantity, $unit_price, $total_price);

    $stmt->execute();

    // Reduce stock quantity
    $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id");

    header("Location: report.php");
}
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

<div class="topbar">
    <span>Sell Product</span>
    <span><?= $_SESSION['username'] ?></span>
</div>

<div class="content">

<div class="form-card">
    <h2>Sell Product</h2>

    <form method="POST">

        <!-- Product Selection -->
        <select name="product_id" required style="width:100%; padding:10px; margin:10px 0;">

            <option value="">Select Product</option>

            <?php while($row = $products->fetch_assoc()): ?>

            <option value="<?= $row['id'] ?>">
                <?= $row['name'] ?> (Stock: <?= $row['quantity'] ?>)
            </option>

            <?php endwhile; ?>

        </select>

        <!-- Quantity -->
        <input type="number" name="quantity" id="quantity" placeholder="Quantity" required>

        <!-- Unit Price -->
        <input type="number" step="0.01" name="unit_price" id="unit_price" placeholder="Unit Price" required>

        <!-- Total -->
        <input type="text" id="total_price" placeholder="Total Price" readonly>

        <button name="sell">Complete Sale</button>

    </form>
</div>

</div>
</div>
</div>

<!-- Auto Calculate -->
<script>
const quantity = document.getElementById('quantity');
const unitPrice = document.getElementById('unit_price');
const total = document.getElementById('total_price');

function calculateTotal() {
    let q = quantity.value || 0;
    let p = unitPrice.value || 0;

    total.value = q * p;
}

quantity.addEventListener('input', calculateTotal);
unitPrice.addEventListener('input', calculateTotal);
</script>