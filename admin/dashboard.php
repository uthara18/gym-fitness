<?php

include '../includes/db.php';

$userCount = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);

$membershipCount = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM memberships")
);

$contactCount = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM contacts")
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h1>Admin Dashboard</h1>

<div class="row mt-4">

<div class="col-md-4">
<div class="card p-3 text-center">
<h2><?php echo $userCount; ?></h2>
<p>Registered Users</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h2><?php echo $membershipCount; ?></h2>
<p>Membership Requests</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h2><?php echo $contactCount; ?></h2>
<p>Contact Messages</p>
</div>
</div>

</div>

</div>

</body>
</html>