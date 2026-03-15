<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['register'])){

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if($check->num_rows > 0){
        $message = "Email already registered!";
    } else {

        $sql = "INSERT INTO users (full_name, email, password, role)
                VALUES ('$full_name', '$email', '$password', 'customer')";

        if($conn->query($sql)){
            // Redirect to login with success message
            header("Location: login.php?registered=success");
            exit();
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-box">

<h2>Create Account</h2>

<?php if($message != "") echo "<p style='color:red;'>$message</p>"; ?>

<form method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email ID" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">REGISTER</button>
</form>

<p style="margin-top:15px;">
Already have an account? <a href="login.php">Login</a>
</p>

</div>

</body>
</html>