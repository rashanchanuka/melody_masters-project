<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
    echo "Cart is Empty!";
    exit();
}

$total = 0;
$has_physical = false;

foreach($_SESSION['cart'] as $id => $qty){

    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    $total += $product['price'] * $qty;

    if($product['product_type'] == 'physical'){
        $has_physical = true;
    }
}

if($has_physical){
    $shipping = ($total > 100) ? 0 : 10;
} else {
    $shipping = 0;
}

$grand_total = $total + $shipping;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<h2>Checkout Summary</h2>

<div class="order-box">
    <p><strong>Subtotal:</strong> Rs. <?php echo $total; ?></p>
    <p><strong>Shipping:</strong> Rs. <?php echo $shipping; ?></p>
    <p><strong>Grand Total:</strong> Rs. <?php echo $grand_total; ?></p>
</div>

<a href="payment.php">
    <button>Proceed to Payment</button>
</a>

</body>
</html>