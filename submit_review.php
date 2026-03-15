<?php
session_start();
include("config/db.php");

if(isset($_POST['submit_review'])){

    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO reviews (product_id, user_id, rating, comment)
            VALUES ('$product_id', '$user_id', '$rating', '$comment')";

    if($conn->query($sql)){
        echo "Review Submitted!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>