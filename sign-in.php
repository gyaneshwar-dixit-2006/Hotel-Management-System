<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$conn = mysqli_connect("localhost","root","","hotel_management");

if(isset($_POST['loginBtn'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

$_SESSION['user']=$email;
header("Location: dashboard.php");

}
else{
echo "Invalid Email or Password";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>

<body>

<h2>Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<br><br>

<input type="password" name="password" placeholder="Enter Password" required>

<br><br>

<button type="submit" name="loginBtn">Login</button>

</form>

<br><br>

<h3>OR</h3>

<a href="facebook-login.php">
<button>Login with Facebook</button>
</a>

</body>
</html>