<nav style="background: #333; color: #fff; padding: 15px; margin-bottom: 20px;">
    <a href="index.php" style="color:white; margin-right:15px;">Shop</a>
    
    <?php if(isset($_SESSION['user_id'])): ?>
        <span>Welcome, <?= $_SESSION['user_email'] ?></span>
        <a href="checkout.php" style="color:white; margin-left:15px;">Cart (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
        <a href="logout.php" style="color:white; margin-left:15px;">Logout</a>
    <?php else: ?>
        <a href="login.php" style="color:white; margin-right:15px;">Login</a>
        <a href="register.php" style="color:white;">Register</a>
    <?php endif; ?>

    <a href="admin.php" style="color:yellow; float:right;">Admin Dashboard</a>
</nav>