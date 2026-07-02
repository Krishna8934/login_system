<?php
session_start();
include("config/db.php");

$message="";

if(isset($_POST['login'])){

$email=trim($_POST['email']);
$password=$_POST['password'];

$query=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($query)==1){

$user=mysqli_fetch_assoc($query);

if(password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];
$_SESSION['user_name']=$user['name'];

header("Location: dashboard.php");
exit();

}
else{

$message="<div class='alert alert-danger'>Incorrect Password.</div>";

}

}
else{

$message="<div class='alert alert-danger'>Email not found.</div>";

}

}

include("includes/header.php");
?>

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h3 class="text-center mb-4">Login</h3>

<?= $message ?>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<button class="btn btn-success w-100" name="login">
Login
</button>

<p class="text-center mt-3">
New User?
<a href="register.php">Register</a>
</p>

</form>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>