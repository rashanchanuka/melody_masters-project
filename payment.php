<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<h2>Payment Details</h2>

<form method="POST" action="place_order.php">

    <input type="text" placeholder="Card Number" required>
    <input type="text" placeholder="Expiry Date" required>
    <input type="text" placeholder="CVV" required>

    <button type="submit" name="pay">Pay Now</button>
</form>

</body>
</html>