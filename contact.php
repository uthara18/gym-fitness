<?php

include 'includes/db.php';

$message="";

if(isset($_POST['send']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$msg=$_POST['message'];

mysqli_query($conn,
"INSERT INTO contacts(name,email,message)
VALUES('$name','$email','$msg')");

$message="Message sent successfully!";
}

include 'includes/header.php';
?>

<div class="container mt-5">

<h2>Contact Us</h2>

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
placeholder="Your Name"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<textarea
name="message"
class="form-control mb-3"
rows="5"
placeholder="Your Message"
required></textarea>

<button
name="send"
class="btn btn-primary">
Send Message
</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>