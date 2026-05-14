<?php
include 'db.php';

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("
        INSERT INTO users(username,password)
        VALUES(?,?)
    ");

    $stmt->bind_param("ss",$username,$password);

    $stmt->execute();

    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

<div class="auth-page">

<div class="auth-card">

<!-- LEFT -->
<div class="auth-left">

    <h1>StockSys</h1>

    <p>
        Create your account and start managing
        your products, sales, and inventory
        professionally.
    </p>

</div>

<!-- RIGHT -->
<div class="auth-right">

    <h2 class="auth-title">
        Create Account
    </h2>

    <p class="auth-subtitle">
        Register to get started
    </p>

    <form method="POST" class="auth-form">

        <input type="text"
               name="username"
               placeholder="Choose username"
               required>

        <input type="password"
               name="password"
               placeholder="Choose password"
               required>

        <button class="auth-btn"
                name="register">

            Register

        </button>

    </form>

    <div class="auth-link">

        Already have an account?

        <a href="index.php">
            Login
        </a>

    </div>

</div>

</div>

</div>