<?php
include("config/db.php");
session_start();

if(!isset($_GET['id'])){
    echo "Category Not Found!";
    exit();
}

$category_id = $_GET['id'];

$sql = "SELECT * FROM products WHERE category_id=$category_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Category Products</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<h2>Products</h2>

<div class="product-container">

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>

    <div class="product-box">
        <h3><?php echo $row['name']; ?></h3>
        <p>Rs. <?php echo $row['price']; ?></p>

        <form method="POST" action="cart.php">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
    </div>

<?php
    }
} else {
    echo "<p>No Products in this Category</p>";
}
?>

</div>

<?php include("footer.php"); ?>
</body>
</html>