<?php
session_start();
include("config/db.php");

/* Protect page */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Melody Masters</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="dashboard-page">

<?php include("navbar.php"); ?>

<div class="dashboard-overlay">

<h2 style="color:white;">Welcome <?php echo $_SESSION['user_name']; ?> 👋</h2>

<p>You are logged in as: 
<strong><?php echo $_SESSION['role']; ?></strong>
</p>

<hr style="border-color: rgba(255,255,255,0.3);">

<h3>Your Orders</h3>

<?php

$sql = "SELECT * FROM orders WHERE user_id=$user_id ORDER BY id DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){

    while($order = $result->fetch_assoc()){

        echo "<div class='order-box'>";

        echo "<p><strong>Order ID:</strong> ".$order['id']."</p>";
        echo "<p><strong>Total:</strong> Rs. ".$order['total_amount']."</p>";
        echo "<p><strong>Shipping:</strong> Rs. ".$order['shipping_cost']."</p>";
        echo "<p><strong>Status:</strong> ".$order['status']."</p>";

        $order_id = $order['id'];
        $items_sql = "SELECT * FROM order_items WHERE order_id=$order_id";
        $items_result = $conn->query($items_sql);

        echo "<strong>Items:</strong>";
        echo "<ul>";

        while($item = $items_result->fetch_assoc()){

            $product_id = $item['product_id'];
            $product_sql = "SELECT * FROM products WHERE id=$product_id";
            $product_result = $conn->query($product_sql);
            $product = $product_result->fetch_assoc();

            echo "<li>";
            echo $product['name']." | Qty: ".$item['quantity'];

            if($product['product_type'] == 'digital' && $order['status'] == 'paid'){

                $file_sql = "SELECT * FROM digital_products WHERE product_id=$product_id";
                $file_result = $conn->query($file_sql);

                if($file_result->num_rows > 0){
                    $file = $file_result->fetch_assoc();

                    echo " - <a style='color:#00c3ff;' href='assets/digital_products/".$file['file_path']."' download>Download</a>";
                }
            }

            echo "</li>";
        }

        echo "</ul>";
        echo "</div>";
    }

} else {
    echo "<p>No Orders Yet!</p>";
}
?>

</div>

</body>
</html>