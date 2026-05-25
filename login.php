<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Login</h2>

<form method="post">
<input type="text" name="account_no" placeholder="Account Number" required><br>
<input type="password" name="pin" placeholder="PIN" required><br>
<button type="submit" name="login">Login</button>
</form>

<br>
<a href="signup.php"><button>Create Account</button></a>
<br><br>
<a href="forgot.php"><button>Forgot Pin?</button></a>

</div>

</body>
</html>

<?php
if(isset($_POST['login'])){

    $acc = $_POST['account_no'];
    $pin = $_POST['pin'];

    // ✅ FIXED QUERY
    $sql = "SELECT * FROM users WHERE account_number='$acc' AND pin='$pin'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){
        $_SESSION['account_no']=$acc;
        header("Location: dashboard.php");
        exit();
    }else{
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>