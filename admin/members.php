<?php

include '../includes/db.php';

$result = mysqli_query($conn,
"SELECT * FROM users ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Members</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>Registered Users</h2>

    <table class="table table-bordered table-striped">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>