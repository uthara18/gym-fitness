<?php

$bmi = "";
$status = "";

if(isset($_POST['calculate']))
{
    $weight = $_POST['weight'];
    $height = $_POST['height'] / 100;

    if($weight > 0 && $height > 0)
    {
        $bmi = $weight / ($height * $height);

        if($bmi < 18.5)
        {
            $status = "Underweight";
        }
        elseif($bmi < 25)
        {
            $status = "Normal Weight";
        }
        elseif($bmi < 30)
        {
            $status = "Overweight";
        }
        else
        {
            $status = "Obese";
        }
    }
}

include 'includes/header.php';
?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-4">

                <h2 class="text-center mb-4">
                    BMI Calculator
                </h2>

                <form method="POST">

                    <label class="form-label">
                        Weight (kg)
                    </label>

                    <input type="number"
                           name="weight"
                           class="form-control mb-3"
                           placeholder="Enter your weight"
                           required>

                    <label class="form-label">
                        Height (cm)
                    </label>

                    <input type="number"
                           name="height"
                           class="form-control mb-3"
                           placeholder="Enter your height"
                           required>

                    <button type="submit"
                            name="calculate"
                            class="btn btn-primary w-100">
                        Calculate BMI
                    </button>

                </form>

                <?php if($bmi != "") { ?>

                <div class="alert alert-success mt-4">

                    <h4>Your BMI: <?php echo round($bmi,2); ?></h4>

                    <strong>Status:</strong>
                    <?php echo $status; ?>

                </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <div class="mt-5">

        <h3>BMI Categories</h3>

        <table class="table table-bordered">

            <tr>
                <th>BMI Range</th>
                <th>Category</th>
            </tr>

            <tr>
                <td>Below 18.5</td>
                <td>Underweight</td>
            </tr>

            <tr>
                <td>18.5 - 24.9</td>
                <td>Normal Weight</td>
            </tr>

            <tr>
                <td>25 - 29.9</td>
                <td>Overweight</td>
            </tr>

            <tr>
                <td>30 and Above</td>
                <td>Obese</td>
            </tr>

        </table>

    </div>

</div>

<?php include 'includes/footer.php'; ?>