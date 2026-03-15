<?php
session_start();
include("config/db.php");

if(!isset($_GET['id'])){
    echo "Product Not Found!";
    exit();
}

$product_id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id=$product_id";
$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "Product Not Found!";
    exit();
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $product['name']; ?> - Melody Masters</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

<div class="product-box">
    <h2><?php echo $product['name']; ?></h2>
    <p><strong>Brand:</strong> <?php echo $product['brand']; ?></p>
    <p><strong>Price:</strong> Rs. <?php echo $product['price']; ?></p>
</div>

<hr>

<h3>Reviews</h3>

<?php
$review_sql = "SELECT * FROM reviews WHERE product_id=$product_id";
$review_result = $conn->query($review_sql);

if($review_result->num_rows > 0){
    while($review = $review_result->fetch_assoc()){
        echo "<div class='order-box'>";
        echo "<strong>Rating:</strong> ".$review['rating']."/5 <br>";
        echo $review['comment'];
        echo "</div>";
    }
} else {
    echo "<p>No Reviews Yet!</p>";
}
?>

<hr>

<?php
/* Check if user purchased this product */

if(isset($_SESSION['user_id'])){

    $user_id = $_SESSION['user_id'];

    $check_sql = "
        SELECT * FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        WHERE oi.product_id=$product_id 
        AND o.user_id=$user_id
    ";

    $check_result = $conn->query($check_sql);

    if($check_result->num_rows > 0){
?>

<h3>Leave a Review</h3>

<form method="POST" action="submit_review.php">
    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
    
    <label>Rating (1-5)</label>
    <input type="number" name="rating" min="1" max="5" required>

    <label>Comment</label>
    <textarea name="comment" required></textarea>

    <button type="submit" name="submit_review">Submit Review</button>
</form>

<?php
    } else {
        echo "<p>You can review only purchased products.</p>";
    }
}
?>

</body>
</html>