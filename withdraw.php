<?php 
include "config.php";

if(!isset($_SESSION['account_no'])){
    header("Location: index.php");
    exit();
}

$acc = $_SESSION['account_no'];

if(isset($_POST['withdraw'])){
    $amount = $_POST['amount'];

    // ✅ Last balance nikalo
    $bal_query = mysqli_query($conn,"SELECT balance FROM transactions WHERE account_number='$acc' ORDER BY id DESC LIMIT 1");

    if(mysqli_num_rows($bal_query) > 0){
        $bal_data = mysqli_fetch_assoc($bal_query);
        $currentBalance = $bal_data['balance'];
    } else {
        // ✅ agar koi transaction nahi hai
        $user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT initial_deposit FROM users WHERE account_number='$acc'"));
        $currentBalance = $user['initial_deposit'];
    }

    // ✅ balance check
    if($currentBalance >= $amount){

        $newBalance = $currentBalance - $amount;

        // ✅ transaction insert
        mysqli_query($conn,"INSERT INTO transactions(account_number,type,amount,balance) 
        VALUES('$acc','Withdraw','$amount','$newBalance')");

        echo "<script>alert('Amount successfully withdrawn'); window.location='dashboard.php';</script>";
        exit();

    } else {
        echo "<script>alert('Insufficient Balance');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Withdraw</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Withdraw Money</h2>

<form method="post">
<input type="number" name="amount" placeholder="Enter Amount" required>
<button type="submit" name="withdraw">Withdraw</button>
</form>

<br>
<a href="dashboard.php">Back</a>

</div>

</body>
</html>