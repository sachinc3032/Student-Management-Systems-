<?php
session_start();
include "config/database.php";

$error = "";

if(isset($_POST['login'])){

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if(empty($username) || empty($password)){
$error = "Please enter username and password";
}else{

$query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) == 1){

$_SESSION['admin'] = $username;

header("Location: dashboard.php");
exit();

}else{

$error = "Invalid username or password";

}

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="login-body">

<div class="login-container">

<div class="login-card">

<h3 class="text-center mb-4">Admin Login</h3>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="post" onsubmit="return validateLogin()">

<input type="text" name="username" id="username" class="form-control mb-3" placeholder="Username">

<input type="password" name="password" id="password" class="form-control mb-3" placeholder="Password">

<button type="submit" name="login" class="btn btn-primary w-100">
Login
</button>

</form>

</div>

</div>

<script src="assets/js/login.js"></script>

</body>
</html>