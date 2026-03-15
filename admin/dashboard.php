<?php
include("../config/db.php");
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied!";
    exit();
}

/* TOTAL ORDERS */
$order_result = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$order_data = $order_result->fetch_assoc();
$total_orders = $order_data['total_orders'];

/* TOTAL REVENUE */
$revenue_result = $conn->query("SELECT SUM(total_amount + shipping_cost) AS total_revenue FROM orders");
$revenue_data = $revenue_result->fetch_assoc();
$total_revenue = $revenue_data['total_revenue'] ?? 0;

/* TOTAL USERS */
$user_result = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$user_data = $user_result->fetch_assoc();
$total_users = $user_data['total_users'];

/* LOW STOCK PRODUCTS */
$low_stock_result = $conn->query("SELECT * FROM products WHERE stock < 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include("../navbar.php"); ?>

<h2>Admin Dashboard</h2>

<div class="product-container">

    <div class="product-box">
        <h3>Total Orders</h3>
        <p><?php echo $total_orders; ?></p>
    </div>

    <div class="product-box">
        <h3>Total Revenue</h3>
        <p>Rs. <?php echo number_format($total_revenue,2); ?></p>
    </div>

    <div class="product-box">
        <h3>Total Users</h3>
        <p><?php echo $total_users; ?></p>
    </div>

</div>

<hr>

<h3>Low Stock Products (Stock < 5)</h3>

<?php
if($low_stock_result->num_rows > 0){
    while($row = $low_stock_result->fetch_assoc()){
        echo "<div class='order-box'>";
        echo "<strong>".$row['name']."</strong> - Stock: ".$row['stock'];
        echo "</div>";
    }
} else {
    echo "<p>No Low Stock Products.</p>";
}
?>

</body>
</html>