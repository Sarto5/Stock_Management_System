<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("
        SELECT * FROM users
        WHERE username=?
    ");

    $stmt->bind_param("s",$username);

    $stmt->execute();

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    if($user && $password == $user['password']){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");

    }else{

        $error = "Invalid username or password";
    }
}
?>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

<div class="auth-page">

<div class="auth-card">

<!-- LEFT -->
<div class="auth-left">

    <h1>StockSys</h1>

    <p>
        Professional stock management system
        for tracking products, monitoring sales,
        managing inventory, and analyzing profit.
    </p>

</div>

<!-- RIGHT -->
<div class="auth-right">

    <h2 class="auth-title">
        Welcome Back
    </h2>

    <p class="auth-subtitle">
        Login to continue
    </p>

    <?php if(isset($error)): ?>

        <p style="color:red; margin-bottom:15px;">
            <?= $error ?>
        </p>

    <?php endif; ?>

    <form method="POST" class="auth-form">

        <input type="text"
               name="username"
               placeholder="Enter username"
               required>

        <input type="password"
               name="password"
               placeholder="Enter password"
               required>

        <button class="auth-btn"
                name="login">

            Login

        </button>

    </form>

    <div class="auth-link">

        Don't have an account?

        <a href="register.php">
            Create Account
        </a>

    </div>

</div>

</div>

</div>