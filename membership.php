<?php

include 'includes/db.php';

$message="";

if(isset($_POST['join']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$plan=$_POST['plan'];

mysqli_query($conn,
"INSERT INTO memberships(name,email,plan)
VALUES('$name','$email','$plan')");

header("Location: success.php");
exit();
}

include 'includes/header.php';
?>

<div class="container mt-5">

<h2 class="text-center mb-4">
Membership Plans
</h2>

<div class="row">

<div class="col-md-4">
<div class="card p-3 text-center">
<h3>Basic</h3>
<h4>39AED/month</h4>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h3>Premium</h3>
<h4>79AED/month</h4>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h3>Gold</h3>
<h4>199AED/month</h4>
</div>
</div>

</div>

<br>

<?php
if($message!="")
{
echo "<div class='alert alert-success'>$message</div>";
}
?>

<form method="POST">

<input type="text"
name="name"
class="form-control mb-3"
placeholder="Name"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<select
name="plan"
class="form-control mb-3">

<option>Basic</option>
<option>Premium</option>
<option>Gold</option>

</select>

<button
name="join"
class="btn btn-danger">
Join Membership
</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>