<?php
session_start();
include 'db.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM products WHERE id=$id AND user_id=$user_id");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE products SET name=?, quantity=?, price=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sidii", $name, $quantity, $price, $id, $user_id);
    $stmt->execute();

    header("Location: view_products.php");
}
?>

<form method="POST">
    <input type="text" name="name" value="<?= $row['name'] ?>">
    <input type="number" name="quantity" value="<?= $row['quantity'] ?>">
    <input type="number" name="price" value="<?= $row['price'] ?>">
    <button name="update">Update</button>
</form>