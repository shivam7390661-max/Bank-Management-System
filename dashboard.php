<?php 
include "config.php"; 

if(!isset($_SESSION['account_no'])){
    header("Location: login.php");
    exit();
}

$acc = $_SESSION['account_no'];

// ✅ Correct column name
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE account_number='$acc'"));

// ✅ Balance logic
$bal_query = mysqli_query($conn,"SELECT balance FROM transactions WHERE account_number='$acc' ORDER BY id DESC LIMIT 1");

if(mysqli_num_rows($bal_query) > 0){
    $bal_data = mysqli_fetch_assoc($bal_query);
    $balance = $bal_data['balance'];
}else{
    $balance = $data['initial_deposit'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Welcome <?php echo $data['name']; ?> 👋</h2>

<p><b>Account No:</b> <?php echo $acc; ?></p>
<p><b>Balance:</b> ₹<?php echo $balance; ?></p>

<br>

<a href="deposit.php"><button>Deposit</button></a>
<br><br>

<a href="withdraw.php"><button>Withdraw</button></a>
<br><br>

<a href="history.php"><button>Transaction History</button></a>
<br><br>

<a href="forgot.php"><button>Reset PIN</button></a>
<br><br>

<a href="contact.php"><button>Contact Us</button></a>
<br><br>

<a href="logout.php"><button>Logout</button></a>

</div>

</body>
</html>