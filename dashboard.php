<?php
include("includes/auth.php");
include("includes/header.php");
?>

<div class="card p-5">

<h2>
Welcome,
<?php echo $_SESSION['user_name']; ?>
👋
</h2>

<hr>

<p>

You have successfully logged into the Authentication-Based User Management System.

</p>

<a href="logout.php" class="btn btn-danger mt-3">

Logout

</a>

</div>

<?php include("includes/footer.php"); ?>