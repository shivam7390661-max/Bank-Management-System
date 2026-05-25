<?php 
include "config.php";

if(!isset($_SESSION['account_no'])){
    header("Location: index.php");
    exit();
}

$acc = $_SESSION['account_no'];

if(isset($_POST['deposit'])){
    $amount = $_POST['amount'];

    // ✅ Last balance nikalo (transactions se)
    $bal_query = mysqli_query($conn,"SELECT balance FROM transactions WHERE account_number='$acc' ORDER BY id DESC LIMIT 1");

    if(mysqli_num_rows($bal_query) > 0){
        $bal_data = mysqli_fetch_assoc($bal_query);
        $currentBalance = $bal_data['balance'];
    } else {
        // ✅ agar koi transaction nahi hai to initial deposit lo
        $user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT initial_deposit FROM users WHERE account_number='$acc'"));
        $currentBalance = $user['initial_deposit'];
    }

    // ✅ new balance calculate
    $newBalance = $currentBalance + $amount;

    // ✅ transaction insert karo
    mysqli_query($conn,"INSERT INTO transactions(account_number,type,amount,balance) 
    VALUES('$acc','Deposit','$amount','$newBalance')");

    echo "<script>alert('Amount Deposited Successfully'); window.location='dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Deposit</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Deposit Money</h2>

<form method="post">
Amount: <input type="number" name="amount" required>
<input type="submit" name="deposit" value="Deposit">
</form>

<br>
<a href="dashboard.php">Back</a>

</div>

</body>
</html>