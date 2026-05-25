<?php
$conn = mysqli_connect("localhost","root","","bank_db",3306);

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

session_start();
?>