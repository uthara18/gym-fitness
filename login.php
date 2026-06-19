<?php

session_start();
include 'includes/db.php';

$message = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($result)>0)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user']=$user['name'];

            header("Location:index.php");
            exit();
        }
        else
        {
            $message="Wrong password";
        }
    }
    else
    {
        $message="User not found";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h2 class="text-center mb-4">
Login
</h2>

<?php
if($message!="")
{
echo "<div class='alert alert-danger'>$message</div>";
}
?>

<form method="POST">

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
name="login"
class="btn btn-success w-100">
Login
</button>

</form>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>