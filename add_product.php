<?php
session_start();
include 'db.php';

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];
    $buying_price = $_POST['buying_price'];

    // Optional selling price
    $selling_price = $_POST['selling_price'];

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("
        INSERT INTO products
        (name, quantity, buying_price, selling_price, category, user_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "siddsi",
        $name,
        $quantity,
        $buying_price,
        $selling_price,
        $category,
        $user_id
    );

    $stmt->execute();

    header("Location: view_products.php");
}
?>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

<div class="dashboard">

<div class="sidebar">
    <h2>StockSys</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_product.php">Add Product</a>
    <a href="sell_product.php">Sell Product</a>
    <a href="view_products.php">View Products</a>
    <a href="report.php">Report</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="topbar">
    <span>Add Product</span>
</div>

<div class="content">

<form method="POST">

    <input type="text" name="name" placeholder="Product Name" required>

    <input type="number" name="quantity" placeholder="Quantity" required>

    <input type="text" name="category" placeholder="Category" required>

    <input type="number" step="0.01"
           name="buying_price"
           placeholder="Buying Price"
           required>

    <input type="number" step="0.01"
           name="selling_price"
           placeholder="Selling Price"
           required>

    <button name="add">Add Product</button>

</form>

</div>
</div>
</div>