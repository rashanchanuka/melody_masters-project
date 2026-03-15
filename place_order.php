<?php
session_start();
include("config/db.php");

/* Must login */
if(!isset($_SESSION['user_id'])){
    echo "Please login first!";
    exit();
}

/* Cart must not be empty */
if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
    echo "Cart is Empty!";
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;
$has_physical = false;

/* Calculate total + detect physical products */
foreach($_SESSION['cart'] as $id => $qty){

    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    if(!$product){
        echo "Product not found!";
        exit();
    }

    $total += $product['price'] * $qty;

    if($product['product_type'] == 'physical'){
        $has_physical = true;
    }
}

/* Shipping Rule */
if($has_physical){
    $shipping = ($total > 100) ? 0 : 10;
} else {
    $shipping = 0; // Digital only → No shipping
}

$grand_total = $total + $shipping;

/* Insert order */
$order_sql = "INSERT INTO orders (user_id, total_amount, shipping_cost, status)
              VALUES ('$user_id', '$grand_total', '$shipping', 'paid')";

if(!$conn->query($order_sql)){
    die("Order Insert Error: " . $conn->error);
}

$order_id = $conn->insert_id;

/* Insert order items + stock control */
foreach($_SESSION['cart'] as $id => $qty){

    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    /* Check stock availability (only physical products) */
    if($product['product_type'] == 'physical'){
        if($product['stock'] < $qty){
            echo "Not enough stock for " . $product['name'];
            exit();
        }
    }

    $price = $product['price'];

    /* Insert into order_items */
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price)
                  VALUES ('$order_id', '$id', '$qty', '$price')");

    /* Reduce stock only for physical products */
    if($product['product_type'] == 'physical'){
        $new_stock = $product['stock'] - $qty;
        $conn->query("UPDATE products SET stock=$new_stock WHERE id=$id");
    }
}

/* Clear cart */
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<h2>Payment Successful 🎉</h2>

<div class="order-box">
    <p>Your order has been placed successfully.</p>
    <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
    <p><strong>Total Paid:</strong> Rs. <?php echo $grand_total; ?></p>
</div>

<a href="dashboard.php">
    <button>Go to Dashboard</button>
</a>

</body>
</html>