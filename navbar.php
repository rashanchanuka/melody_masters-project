<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<div class="navbar">

    <div class="nav-left">
        <a href="/melody_masters/index.php" class="logo">🎵 Melody Masters</a>
    </div>

    <div class="nav-right">

        <a href="/melody_masters/index.php">Home</a>
        <a href="/melody_masters/shop.php">Shop</a>
        <a href="/melody_masters/cart.php">Cart</a>

        <!-- Search Bar -->
        <form action="/melody_masters/shop.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search products...">
            <button type="submit">Search</button>
        </form>

        <?php if(isset($_SESSION['user_id'])): ?>

            <!-- Show Welcome Name -->
            <span style="color:white; margin-left:10px;">
                Hi, <?php echo $_SESSION['user_name']; ?>
            </span>

            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="/melody_masters/admin/dashboard.php">Admin Dashboard</a>
                <a href="/melody_masters/admin/add_product.php">Add Product</a>
            <?php else: ?>
                <a href="/melody_masters/dashboard.php">Dashboard</a>
            <?php endif; ?>

            <a href="/melody_masters/logout.php">Logout</a>

        <?php else: ?>

            <a href="/melody_masters/login.php">Login</a>
            <a href="/melody_masters/register.php">Register</a>

        <?php endif; ?>

    </div>

</div>