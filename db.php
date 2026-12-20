<?php
$host = "localhost";
$user = "root";
$password = "prem@1208";
$database = "phptest";

$con = mysqli_connect($host,$user,$password,$database);
if(!$con){
    die("data not connected:".mysqli_connect_error());
}
?>