<?php
session_start();
include("config/db.php");

$error = "";
$success = "";

/* Show success message after registration */
if(isset($_GET['registered'])){
    $success = "Registration Successful! Please Login.";
}

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            // 🔥 REDIRECT TO HOME PAGE
            header("Location: index.php");
            exit();

        } else {
            $error = "Incorrect Password!";
        }

    } else {
        $error = "User Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-box">

<h2>User Login</h2>

<?php if($success != "") echo "<p style='color:lightgreen;'>$success</p>"; ?>
<?php if($error != "") echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email ID" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">LOGIN</button>
</form>

<p style="margin-top:15px;">
Don't have an account? <a href="register.php">Register</a>
</p>

</div>

</body>
</html>