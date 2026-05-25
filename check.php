<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "bank_db";   // ✅ tumhara actual DB name
$port = 3306;           // ✅ correct port

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
else{
    echo "Database Connected Successfully ✅";
}

?>