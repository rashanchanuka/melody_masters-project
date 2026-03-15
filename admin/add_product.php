<?php
include("../config/db.php");
session_start();

/* Protect page */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied!";
    exit();
}

$message = "";

if(isset($_POST['add_product'])){

    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $product_type = $_POST['product_type'];

    /* IMAGE UPLOAD */
    $image_name = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    if(!empty($image_name)){
        move_uploaded_file($temp_name, "../assets/images/" . $image_name);
    }

    /* INSERT PRODUCT */
    $sql = "INSERT INTO products 
            (category_id, name, brand, price, stock, product_type, image)
            VALUES 
            ('$category_id', '$name', '$brand', '$price', '$stock', '$product_type', '$image_name')";

    if($conn->query($sql)){

        $product_id = $conn->insert_id;

        /* DIGITAL FILE UPLOAD */
        if($product_type == 'digital' && !empty($_FILES['digital_file']['name'])){

            $file_name = $_FILES['digital_file']['name'];
            $temp_file = $_FILES['digital_file']['tmp_name'];

            move_uploaded_file($temp_file, "../assets/digital_products/" . $file_name);

            $conn->query("INSERT INTO digital_products (product_id, file_path)
                          VALUES ('$product_id', '$file_name')");
        }

        $message = "Product Added Successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include("../navbar.php"); ?>

<h2>Add Product</h2>

<?php if($message != "") echo "<p>$message</p>"; ?>

<form method="POST" enctype="multipart/form-data">

    <!-- CATEGORY DROPDOWN -->
    <label>Category</label>
    <select name="category_id" required>
        <option value="">Select Category</option>
        <?php
        $cat_sql = "SELECT * FROM categories";
        $cat_result = $conn->query($cat_sql);

        while($cat = $cat_result->fetch_assoc()){
            echo "<option value='".$cat['id']."'>".$cat['name']."</option>";
        }
        ?>
    </select>

    <input type="text" name="name" placeholder="Product Name" required>
    <input type="text" name="brand" placeholder="Brand">
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" name="stock" placeholder="Stock" required>

    <label>Product Type</label>
    <select name="product_type">
        <option value="physical">Physical</option>
        <option value="digital">Digital</option>
    </select>

    <label>Product Image</label>
    <input type="file" name="image" required>

    <label>Digital File (Only for Digital Products)</label>
    <input type="file" name="digital_file">

    <button type="submit" name="add_product">Add Product</button>
</form>

</body>
</html>