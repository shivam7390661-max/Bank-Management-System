<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Bank Account Signup</h2>

<form method="post">

<label>Full Name</label><br>
<input type="text" name="name" required><br><br>

<label>Date of Birth</label><br>
<input type="date" name="dob" required><br><br>

<label>Aadhar Number</label><br>
<input type="text" name="aadhar" required><br><br>

<label>PAN Number</label><br>
<input type="text" name="pan" required><br><br>

<label>Phone Number</label><br>
<input type="text" name="phone" required><br><br>

<label>Full Address</label><br>
<input type="text" name="address" required><br><br>

<label>Opening Balance</label><br>
<input type="number" name="balance" required><br><br>

<button type="submit" name="signup">Create Account</button>

</form>

<br>
<a href="login.php"><button>Back to Login</button></a>

</div>

</body>
</html>

<?php
if(isset($_POST['signup'])){

    // 🔥 UNIQUE ACCOUNT NUMBER GENERATION
    do {
        $acc_no = rand(1000000000,9999999999);
        $check = mysqli_query($conn, "SELECT * FROM users WHERE account_number='$acc_no'");
    } while(mysqli_num_rows($check) > 0);

    // 🔐 PIN GENERATE
    $pin = rand(1000,9999);

    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $aadhar = $_POST['aadhar'];
    $pan = $_POST['pan'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $balance = $_POST['balance'];

    // ✅ CORRECT INSERT QUERY
    $sql = "INSERT INTO users 
    (name,dob,phone,aadhar,pan,address,initial_deposit,account_number,pin)
    VALUES
    ('$name','$dob','$phone','$aadhar','$pan','$address','$balance','$acc_no','$pin')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Account Created!\\nAccount No: $acc_no\\nPIN: $pin');</script>";
    }else{
        echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
    }
}
?>