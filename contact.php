<?php 
include "config.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Contact Us</h2>

<form method="post">

<label>Name</label><br>
<input type="text" name="name" required><br><br>

<label>Email</label><br>
<input type="email" name="email" required><br><br>

<label>Message</label><br>
<textarea name="message" required></textarea><br><br>

<button type="submit" name="send">Send Message</button>

</form>

<br>
<a href="dashboard.php"><button>Back</button></a>

</div>

</body>
</html>

<?php
if(isset($_POST['send'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    // 👇 database me insert
    mysqli_query($conn,"INSERT INTO contact(name,email,message) 
    VALUES('$name','$email','$msg')");

    echo "<script>alert('Message Saved Successfully!');</script>";
}
?>