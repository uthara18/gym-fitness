<?php
include 'includes/db.php';

$message = "";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "Email already registered";
    }
    else
    {
        mysqli_query($conn,"INSERT INTO users(name,email,password)
        VALUES('$name','$email','$password')");

        $message = "Registration successful";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card p-4">

                <h2 class="text-center mb-4">Create Account</h2>

                <?php
                if($message!="")
                {
                    echo "<div class='alert alert-info'>$message</div>";
                }
                ?>

                <form method="POST">

                    <input type="text" name="name"
                    class="form-control mb-3"
                    placeholder="Full Name" required>

                    <input type="email" name="email"
                    class="form-control mb-3"
                    placeholder="Email Address" required>

                    <input type="password" name="password"
                    class="form-control mb-3"
                    placeholder="Password" required>

                    <button class="btn btn-danger w-100"
                    name="register">
                    Register
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>