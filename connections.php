<?php 
$host_name = "localhost:3307";
$db_user = "root";
$db_pass = "";
$db_name = "cruddatabase";
$db_connection = mysqli_connect($host_name, $db_user, $db_pass, $db_name);

if(!$db_connection) {
    die("Somthing Went Wrong");

}


?>