<?php
$servername="localhost";
$username="root";
$passwprd="";

$conn=new mysqli($servername,$username,$passwprd);

if($conn->connect_error){
die "connection error".$conn->connect_error;
}

echo"connection sucessfully!";
?>