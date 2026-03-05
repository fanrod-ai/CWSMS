<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "cwsms";

$conn = mysqli_connect($localhost, $username, $password, $dbname);
 
if($conn->connect_error)
    {
        die("connection failed:".$conn->connect_error);
    }
    ?>