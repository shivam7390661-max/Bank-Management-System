<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>🏦Bank Management System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php if(!isset($_SESSION['acc'])){ ?>

<div class="container">

<!-- 👇 NEW HOME TEXT (बस ये add किया है) -->
<h1 style="color:white; text-align:center;">Welcome to Bank Management System</h1>
<p style="color:white; text-align:center;">Your secure banking solution</p>

<br>

<h2>Login</h2>
<form action="login.php" method="POST">
Account No: <input type="number" name="acc" required><br><br>
PIN: <input type="number" name="pin" required><br><br>
<button type="submit">Login</button>
</form>

<br>
<a href="signup.php">Create Account</a>

</div>

<?php } else { ?>

<div class="container">
<h2>Welcome <?php echo $_SESSION['name']; ?></h2>
Balance: ₹<?php echo $_SESSION['balance']; ?><br><br>

<a href="deposit.php"><button>Deposit</button></a>
<a href="withdraw.php"><button>Withdraw</button></a>
<a href="history.php"><button>History</button></a>
<a href="logout.php"><button>Logout</button></a>
</div>

<?php } ?>

<div class="footer">
    <p>© 2026 Bank Management System | Designed by Preeti Kumari</p>
</div>
</body>
</html>