<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if(empty($name) || empty($email) || empty($password) || empty($confirm)){
        $message = "<div class='alert alert-danger'>All fields are required.</div>";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $message = "<div class='alert alert-danger'>Invalid email.</div>";
    }
    elseif($password != $confirm){
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    }
    else{

        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check)>0){
            $message = "<div class='alert alert-danger'>Email already exists.</div>";
        }
        else{

            $hash = password_hash($password,PASSWORD_DEFAULT);

            mysqli_query($conn,"INSERT INTO users(name,email,password)
            VALUES('$name','$email','$hash')");

            header("Location: login.php");
            exit();
        }
    }

}

include("includes/header.php");
?>

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h3 class="text-center mb-4">Register</h3>

<?= $message ?>

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<div class="mb-3">
<label>Confirm Password</label>
<input type="password" name="confirm" class="form-control">
</div>

<button class="btn btn-primary w-100" name="register">
Register
</button>

<p class="text-center mt-3">
Already have an account?
<a href="login.php">Login</a>
</p>

</form>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>