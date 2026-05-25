<?php 
include "config.php";

if(!isset($_SESSION['account_no'])){
    header("Location: index.php");
    exit();
}

$acc = $_SESSION['account_no'];

// ✅ Correct column name + latest first
$result = mysqli_query($conn,"SELECT * FROM transactions WHERE account_number='$acc' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaction History</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Transaction History</h2>

<table border="1" width="100%">
<tr>
<th>Type</th>
<th>Amount</th>
<th>Balance</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['type']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td>₹<?php echo $row['balance']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php"><button>Back</button></a>

</div>

</body>
</html>