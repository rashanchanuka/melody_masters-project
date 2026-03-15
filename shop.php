<?php
include("config/db.php");
session_start();

$search = "";
$category_filter = "";
$min_price = "";
$max_price = "";

$sql = "SELECT * FROM products WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = $_GET['search'];
    $sql .= " AND name LIKE '%$search%'";
}

if(isset($_GET['category']) && $_GET['category'] != ""){
    $category_filter = $_GET['category'];
    $sql .= " AND category_id='$category_filter'";
}

if(isset($_GET['min_price']) && $_GET['min_price'] != ""){
    $min_price = $_GET['min_price'];
    $sql .= " AND price >= '$min_price'";
}

if(isset($_GET['max_price']) && $_GET['max_price'] != ""){
    $max_price = $_GET['max_price'];
    $sql .= " AND price <= '$max_price'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shop - Melody Masters</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<h2>Shop Products</h2>

<!-- FILTER FORM -->
<form method="GET">
    <select name="category">
        <option value="">All Categories</option>
        <?php
        $cat_sql = "SELECT * FROM categories";
        $cat_result = $conn->query($cat_sql);
        while($cat = $cat_result->fetch_assoc()){
            echo "<option value='".$cat['id']."'>".$cat['name']."</option>";
        }
        ?>
    </select>

    <input type="number" name="min_price" placeholder="Min Price">
    <input type="number" name="max_price" placeholder="Max Price">

    <button type="submit">Filter</button>
</form>

<div class="product-container">

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>

    <div class="product-box">
        <?php if($row['image']){ ?>
            <img src="assets/images/<?php echo $row['image']; ?>" width="100%">
        <?php } ?>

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
    echo "<p>No Products Found</p>";
}
?>

</div>

<?php include("footer.php"); ?>
</body>
</html>