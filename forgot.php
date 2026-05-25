<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot PIN</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Reset PIN</h2>

<form method="post">

<input type="text" name="account_no" placeholder="Account No" required><br><br>

<input type="text" name="aadhar" placeholder="Aadhar Number" required><br><br>

<input type="submit" name="reset" value="Reset PIN">

</form>

<br>
<a href="dashboard.php"><button>Back</button></a>

</div>

</body>
</html>

<?php
if(isset($_POST['reset'])){

    $acc = $_POST['account_no'];
    $aadhar = $_POST['aadhar'];

    // ✅ FIXED QUERY
    $check = mysqli_query($conn,"SELECT * FROM users WHERE account_number='$acc' AND aadhar='$aadhar'");

    if(mysqli_num_rows($check)>0){

        // 🔐 New PIN generate
        $newpin = rand(1000,9999);

        // ✅ Update PIN
        mysqli_query($conn,"UPDATE users SET pin='$newpin' WHERE account_number='$acc'");

        echo "<script>alert('Your New PIN is: $newpin'); window.location='login.php';</script>";

    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>