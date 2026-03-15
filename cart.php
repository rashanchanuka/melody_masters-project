<?php
session_start();
include("config/db.php");

/* Add to cart */
if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] += 1;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
}

/* Remove item */
if(isset($_GET['remove'])){
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
}

/* Clear cart */
if(isset($_GET['clear'])){
    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<h2>Your Cart</h2>

<?php

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

    $grand_total = 0;
    $has_physical = false;

    foreach($_SESSION['cart'] as $id => $qty){

        $result = $conn->query("SELECT * FROM products WHERE id=$id");
        $product = $result->fetch_assoc();

        $item_total = $product['price'] * $qty;
        $grand_total += $item_total;

        if($product['product_type'] == 'physical'){
            $has_physical = true;
        }

        echo "<div class='order-box'>";
        echo "<h3>".$product['name']."</h3>";
        echo "<p>Price: Rs. ".$product['price']."</p>";
        echo "<p>Quantity: ".$qty."</p>";
        echo "<p>Total: Rs. ".$item_total."</p>";
        echo "<a href='cart.php?remove=".$id."'><button>Remove</button></a>";
        echo "</div>";
    }

    /* Shipping Preview */
    if($has_physical){
        $shipping = ($grand_total > 100) ? 0 : 10;
    } else {
        $shipping = 0;
    }

    $final_total = $grand_total + $shipping;

    echo "<div class='order-box'>";
    echo "<h3>Summary</h3>";
    echo "<p><strong>Subtotal:</strong> Rs. ".$grand_total."</p>";
    echo "<p><strong>Shipping:</strong> Rs. ".$shipping."</p>";
    echo "<p><strong>Grand Total:</strong> Rs. ".$final_total."</p>";
    echo "</div>";

    echo "<a href='checkout.php'><button>Proceed to Checkout</button></a> ";
    echo "<a href='cart.php?clear=1'><button>Clear Cart</button></a>";

} else {
    echo "<p>Cart is Empty!</p>";
}
?>

</body>
</html>